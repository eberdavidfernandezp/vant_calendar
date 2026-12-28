<?php

use App\Models\Calendar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Sleep;
use Tests\TestCase;

class InstagramPublishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
    parent::setUp();
    Sleep::fake();
    config([
        'app.url' => 'https://vant.test',
        'services.instagram.ig_user_id' => '123',
        'services.instagram.access_token' => 'token',
        'services.instagram.auto_publish' => true,
        'services.instagram.timezone' => 'America/Caracas',
        'services.portfolio_admins' => 'admin@vant.test',
    ]);
    @mkdir(public_path('uploads/mockups'), 0755, true);
    file_put_contents(public_path('uploads/mockups/ig test.jpg'), 'x');
}

protected function tearDown(): void
{
    @unlink(public_path('uploads/mockups/ig test.jpg'));
    parent::tearDown();
}

public function test_sin_zona_configurada_usa_el_reloj_del_servidor(): void
{
    Http::fake();
    config(['services.instagram.auto_publish' => false, 'services.instagram.timezone' => null]);
    $now = Carbon::now(\App\Services\InstagramPublisherService::timezone());
    $due = $this->igEntry('admin@vant.test', $now->copy()->subMinute());

    $this->artisan('vant:publish-instagram')->expectsOutputToContain("#{$due->id_calendar}")->assertSuccessful();
}

public function test_video_con_indice_al_final_se_reordena(): void
{
    $atom = fn (string $type, string $body) => pack('N', strlen($body) + 8) . $type . $body;
    $ftyp = $atom('ftyp', 'qt  ');
    $mdat = $atom('mdat', 'DATOS');
    $stco = $atom('stco', pack('N3', 0, 1, strlen($ftyp) + 8));
    $moov = $atom('moov', $atom('trak', $atom('mdia', $atom('minf', $atom('stbl', $stco)))));
    file_put_contents(public_path('uploads/mockups/ig test.mov'), $ftyp . $mdat . $moov);

    $entry = $this->igEntry('admin@vant.test', Carbon::now('America/Caracas'));
    $method = new \ReflectionMethod(\App\Services\InstagramPublisherService::class, 'faststart');
    $target = $method->invoke(new \App\Services\InstagramPublisherService, $entry, 'uploads/mockups/ig test.mov', 0);
    $out = file_get_contents(public_path($target));
    @unlink(public_path($target));
    @unlink(public_path('uploads/mockups/ig test.mov'));

    $this->assertSame(strlen($ftyp . $mdat . $moov), strlen($out));
    $this->assertLessThan(strpos($out, 'mdat'), strpos($out, 'moov'));
    $this->assertSame('DATOS', substr($out, unpack('N', $out, strpos($out, 'stco') + 12)[1], 5));
}

private function igEntry(string $email, Carbon $at): Calendar
{
    $row = fn (string $table, array $data) => DB::table($table)->insertGetId($data);
    $calendar = new Calendar;
    $calendar->user_id = User::factory()->create(['email' => $email])->id;
    $calendar->id_date = $row('date', ['year' => $at->year, 'month' => $at->month, 'day' => $at->day, 'hour' => $at->format('H:i:s')]);
    $calendar->id_copy = $row('copy', ['copy' => 'Hola']);
    $calendar->id_cta = $row('cta', ['cta_txt' => 'Escríbenos']);
    $calendar->id_feed = $row('feed', ['feed_txt' => 'x']);
    $calendar->id_social_m = $row('social_media', ['instagram' => 'Instagram']);
    $calendar->id_mr = $row('media_resource', ['static_post' => true]);
    $calendar->id_content_type = $row('content_type', ['marketing' => true]);
    $calendar->id_mockup = $row('mockup', ['mockup' => 'uploads/mockups/ig test.jpg']);
    $calendar->status = 'en_proceso';
    $calendar->save();

    return $calendar;
}

private function fakeMeta(): void
{
    Http::fake([
        '*/123/media_publish' => Http::response(['id' => 'media1']),
        '*/123/media' => Http::response(['id' => 'cont1']),
        '*/cont1*' => Http::response(['status_code' => 'FINISHED']),
    ]);
}

public function test_publica_solo_lo_vencido_de_un_admin_una_sola_vez(): void
{
    $this->fakeMeta();
    $now = Carbon::now('America/Caracas');
    $due = $this->igEntry('admin@vant.test', $now->copy()->subMinutes(5));
    $future = $this->igEntry('a2@vant.test', $now->copy()->addHour());
    $outsider = $this->igEntry('otro@vant.test', $now->copy()->subMinutes(5));
    config(['services.portfolio_admins' => 'admin@vant.test,a2@vant.test']);

    $this->artisan('vant:publish-instagram')->assertSuccessful();
    $this->artisan('vant:publish-instagram')->assertSuccessful();

    $this->assertSame(['media1', 'publicado'], [$due->fresh()->ig_media_id, $due->fresh()->status]);
    $this->assertNull($future->fresh()->ig_media_id);
    $this->assertNull($outsider->fresh()->ig_media_id);
    Http::assertSentCount(3);
    Http::assertSent(fn ($r) => ($r['image_url'] ?? '') === 'https://vant.test/uploads/mockups/ig%20test.jpg' && $r['caption'] === "Hola\nEscríbenos");
}

public function test_dry_run_no_llama_a_meta(): void
{
    Http::fake();
    config(['services.instagram.auto_publish' => false]);
    $this->igEntry('admin@vant.test', Carbon::now('America/Caracas')->subMinute());

    $this->artisan('vant:publish-instagram')->expectsOutputToContain('dry-run')->assertSuccessful();
    Http::assertNothingSent();
}

public function test_guarda_error_de_meta_y_solo_admins(): void
{
    Http::fake(['*' => Http::response(['error' => ['message' => 'Token vencido']], 400)]);
    $entry = $this->igEntry('admin@vant.test', Carbon::now('America/Caracas'));
    $route = route('calendar.publishInstagram', $entry->id_calendar);

    $this->actingAs(User::factory()->create())->post($route)->assertForbidden();
    $this->actingAs(User::find($entry->user_id))->post($route)->assertSessionHas('error');

    $this->assertSame(['failed', 'Token vencido'], [$entry->fresh()->ig_publish_status, $entry->fresh()->ig_error_message]);

    $this->get(route('calendar.show', $entry->id_calendar))->assertOk()->assertSee('Publicar en Instagram ahora')->assertSee('Token vencido');
    $this->get(route('calendar.index'))->assertOk()->assertSee('Error de Instagram');
}

public function test_video_lento_queda_en_proceso_y_el_cron_lo_termina_aun_en_dry_run(): void
{
    file_put_contents(public_path('uploads/mockups/ig.mp4'), 'x');
    $finished = false;
    Http::fake(function ($request) use (&$finished) {
        return Http::response(match (true) {
            str_ends_with($request->url(), 'media_publish') => ['id' => 'media1'],
            str_ends_with($request->url(), '/media') => ['id' => 'cont1'],
            default => ['status_code' => $finished ? 'FINISHED' : 'IN_PROGRESS'],
        });
    });
    $entry = $this->igEntry('admin@vant.test', Carbon::now('America/Caracas')->addDay());
    DB::table('mockup')->update(['mockup' => 'uploads/mockups/ig.mp4']);
    DB::table('media_resource')->update(['static_post' => false, 'reel' => true]);

    $this->actingAs(User::find($entry->user_id))
        ->post(route('calendar.publishInstagram', $entry->id_calendar))->assertSessionHas('warning');
    $this->assertSame(['processing', 'cont1'], [$entry->fresh()->ig_publish_status, $entry->fresh()->ig_container_id]);

    $finished = true;
    config(['services.instagram.auto_publish' => false]);
    $this->artisan('vant:publish-instagram')->assertSuccessful();

    $this->assertSame('media1', $entry->fresh()->ig_media_id);
    Http::assertSentCount(1 + 15 + 2); // crear una sola vez
    unlink(public_path('uploads/mockups/ig.mp4'));
}

public function test_carrusel_con_png_sube_guarda_orden_publica_y_borra(): void
{
    $sent = [];
    Http::fake(function ($request) use (&$sent) {
        if (str_ends_with($request->url(), '/media')) {
            $sent[] = $request->data();
            if (isset($request['image_url'])) {
                $file = public_path(ltrim(parse_url($request['image_url'], PHP_URL_PATH), '/'));
                $this->assertSame('image/jpeg', getimagesize($file)['mime']);
            }

            return Http::response(['id' => 'c' . count($sent)]);
        }

        return Http::response(['id' => 'media1', 'status_code' => 'FINISHED']);
    });
    $user = User::factory()->create(['email' => 'admin@vant.test']);
    $form = ['fecha' => '2030-01-01', 'hora' => '10:00', 'red_social' => 'Instagram', 'tipo_contenido' => 'Marketing',
        'recurso' => 'Carrusel', 'feed' => 'f', 'cta' => 'c', 'copy' => 'Hola'];

    $this->actingAs($user)->post(route('calendar.store'), $form + ['mockup_files' => [UploadedFile::fake()->image('a.png')]])
        ->assertSessionHasErrors('mockup_files');
    $this->post(route('calendar.store'), $form + ['mockup_files' => [UploadedFile::fake()->image('a.png'), UploadedFile::fake()->image('b.jpg')]])
        ->assertSessionHasNoErrors();

    $entry = Calendar::with('mockup.mediaItems')->firstOrFail();
    $paths = $entry->mockup->mediaItems->pluck('file_path');
    $this->assertStringEndsWith('a.png', $entry->mockup->mockup);
    $this->assertSame($entry->mockup->mockup, $paths[0]);

    $this->post(route('calendar.publishInstagram', $entry->id_calendar))->assertSessionHas('success');
    $this->assertSame('c1,c2', $sent[2]['children']);
    $this->assertSame('CAROUSEL', $sent[2]['media_type']);
    $this->assertSame([], glob(public_path('uploads/mockups/tmp_ig/*')));

    foreach (['create' => null, 'edit' => $entry->id_calendar, 'show' => $entry->id_calendar] as $view => $id) {
        $this->get(route("calendar.$view", $id))->assertOk();
    }
    $this->get(route('calendar.board'))->assertOk();
    $this->get(route('dashboard'))->assertOk();

    $this->delete(route('calendar.destroy', $entry->id_calendar));
    foreach ($paths as $path) {
        $this->assertFileDoesNotExist(public_path($path));
    }
    $this->assertDatabaseCount('mockup_media', 0);
}
}
