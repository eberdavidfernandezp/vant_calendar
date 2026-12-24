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
        return back()->with('success', $project->is_public ? 'Proyecto publicado en el portfolio.' : 'Proyecto ocultado del portfolio.');
    }
    private function save(Request $request, PortfolioProject $project) {
        $data = $request->validate([
            'client_name' => 'required|string|max:100',
            'category' => 'required|in:'.implode(',', array_keys(PortfolioProject::CATEGORIES)),
            'status' => 'required|in:completed,in_progress',
            'short_result' => 'required|string|max:140',
            'before_label' => 'nullable|string|max:160', 'after_label' => 'nullable|string|max:160',
            'plan_used' => 'required|string|max:60', 'live_url' => 'nullable|url:http,https|max:255',
            'instagram_posts' => 'nullable|array|max:5',
            'instagram_posts.*' => ['nullable', 'url', 'max:500', 'regex:~^https://(www\.)?instagram\.com/(p|reel)/[A-Za-z0-9_-]+/?(\?.*)?$~'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], ['instagram_posts.*.regex' => 'Usa un enlace de publicación o reel: https://www.instagram.com/p/... o /reel/...']);
        unset($data['image']);
        $data['instagram_posts'] = array_values(array_map(fn ($u) => strtok($u, '?'), array_filter($data['instagram_posts'] ?? [])));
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
