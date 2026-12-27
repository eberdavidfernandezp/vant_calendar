<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MockupMedia extends Model
{
    protected $table = 'mockup_media';
    protected $fillable = ['id_mockup', 'file_path', 'sort_order'];
}
