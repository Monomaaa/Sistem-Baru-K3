<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ketinggian extends Model
{
    use HasFactory;
    protected $table = 'ketinggian';
    protected $guarded = ['id'];
    // protected $fillable = ['lokasi_pekerjaan','deskripsi_pekerjaan','tanggal_in','durasi','tanggal_out','pertanyaan_1','pertanyaan_2','pertanyaan_3','pertanyaan_4','pertanyaan_5','pertanyaan_6','pertanyaan_7','pertanyaan_8','pertanyaan_9','pertanyaan_10','pertanyaan_11','pertanyaan_12','pertanyaan_13','pertanyaan_14','status_spv','status_manager','status_hse'];

}
