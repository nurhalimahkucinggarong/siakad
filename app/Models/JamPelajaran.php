<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JamPelajaran extends Model
{
    protected $fillable = ['ke', 'jam_mulai', 'jam_selesai', 'is_istirahat'];
    protected $casts    = ['is_istirahat' => 'boolean'];
 
    public function getRangeAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . '–' . substr($this->jam_selesai, 0, 5);
    }
}