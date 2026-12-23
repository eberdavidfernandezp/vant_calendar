<?php
namespace App\Http\Controllers;
use App\Models\PortfolioProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
class PortfolioAdminController extends Controller {
    public function index() { return view('admin.portfolio.index', ['projects' => PortfolioProject::orderBy('sort_order')->latest('id')->get()]); }
    public function create() { return view('admin.portfolio.form', ['project' => new PortfolioProject(['is_public' => false])]); }
    public function edit(PortfolioProject $project) { return view('admin.portfolio.form', compact('project')); }
    public function store(Request $request) { return $this->save($request, new PortfolioProject); }
    public function update(Request $request, PortfolioProject $project) { return $this->save($request, $project); }
    public function destroy(PortfolioProject $project) {
        $this->deleteImage($project->cover_image);
        $project->delete();
        return back()->with('ok', 'Proyecto eliminado.');
    }
    public function toggleVisibility(PortfolioProject $project) {
        $project->update(['is_public' => !$project->is_public]);
        return back()->with('ok', 'Visibilidad actualizada.');
    }
    private function save(Request $request, PortfolioProject $project) {
        $data = $request->validate([
            'client_name' => 'required|string|max:100', 'industry' => 'required|string|max:100',
            'category' => 'required|in:web,visual,identidad', 'status' => 'required|in:completed,in_progress',
            'plan_used' => 'required|string|max:60', 'timeframe' => 'nullable|string|max:50',
            'challenge' => 'required|string|max:1000', 'solution' => 'required|string|max:1000',
            'before_label' => 'nullable|string|max:160', 'after_label' => 'nullable|string|max:160',
            'metrics' => 'required|array|size:3', 'metrics.*.label' => 'nullable|string|max:30', 'metrics.*.value' => 'nullable|string|max:20',
            'client_quote' => 'nullable|string|max:500', 'live_url' => 'nullable|url:http,https|max:255',
            'sort_order' => 'nullable|integer|min:0|max:9999', 'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $data['metrics_json'] = array_values(array_filter($data['metrics'], fn ($m) => ($m['label'] ?? '') !== '' && ($m['value'] ?? '') !== ''));
        unset($data['metrics'], $data['image']);
        $data['sort_order'] ??= 0;
        $data['is_public'] = $request->boolean('is_public');
        if ($file = $request->file('image')) {
            $name = Str::uuid().'.'.$file->extension();
            $file->move(public_path('uploads/portfolio'), $name);
            $this->deleteImage($project->cover_image);
            $data['cover_image'] = "uploads/portfolio/$name";
        }
        $project->fill($data)->save();
        return redirect()->route('admin.portfolio.index')->with('ok', 'Proyecto guardado.');
    }
    private function deleteImage(?string $path): void {
        if ($path && str_starts_with($path, 'uploads/portfolio/')) File::delete(public_path($path));
    }
}
