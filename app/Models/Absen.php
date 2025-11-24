<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    protected $table = 'absen';
    protected $guarded = ['id_absen'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'rfid', 'rfid');
    }
}
