<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $table = 'classes';

    protected $fillable = ['user_id', 'nama_kelas', 'kode_kelas'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vocabularies()
    {
        return $this->hasMany(Vocabulary::class, 'class_id');
    }

    public function mindTarget()
    {
        return $this->hasOne(MindTarget::class, 'class_id');
    }
}
