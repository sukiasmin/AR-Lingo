<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MindTarget extends Model
{
    protected $fillable = ['class_id', 'mind_path', 'total_targets', 'compiled_at'];

    protected $casts = ['compiled_at' => 'datetime'];

    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}
