<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PortfolioProject extends Model {
    protected $guarded = ['id'];
    protected $casts = ['metrics_json' => 'array', 'is_public' => 'boolean', 'instagram_posts' => 'array'];
    public const CATEGORIES = ['web' => 'Web', 'identidad' => 'Identidad Visual', 'contenido' => 'Estrategia / Contenido', 'sistema360' => 'Sistema 360°'];
    public function imageUrl(): ?string {
        return $this->cover_image ? asset($this->cover_image) : null;
    }
}
