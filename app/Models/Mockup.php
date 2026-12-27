<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mockup extends Model
{
    protected $table = 'mockup';
    protected $primaryKey = 'id_mockup';
    public $timestamps = false;

    public function mediaItems()
    {
        return $this->hasMany(MockupMedia::class, 'id_mockup', 'id_mockup')->orderBy('sort_order');
    }
}