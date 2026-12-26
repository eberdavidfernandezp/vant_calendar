<?php

use App\Models\Calendar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstagramPublishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
    parent::setUp();
    config([
        'app.url' => 'https://vant.test',
        'services.instagram.ig_user_id' => '123',
        'services.instagram.access_token' => 'token',
        'services.instagram.auto_publish' => true,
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
    $this->get(route('calendar.index'))->assertOk()->assertSee('Error Instagram');
}
}
