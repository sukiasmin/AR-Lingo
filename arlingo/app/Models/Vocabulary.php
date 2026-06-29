<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    protected $fillable = [
        'class_id', 'category_id', 'nama_id', 'nama_en',
        'marker_path', 'model_path', 'audio_id_path', 'audio_en_path', 'target_index',
        'default_scale', 'default_pos_x', 'default_pos_y',
    ];

    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
