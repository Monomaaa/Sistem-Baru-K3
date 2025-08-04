<?php

namespace App\Http\Controllers;

use App\Models\Ketinggian;
use App\Models\Pekerjaan;
use App\Models\Karyawan;
use App\Models\TimKetinggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PekerjaanController extends Controller
{
    public function index()
    {
        // Contoh data, sesuaikan dengan kebutuhan
        $data = Pekerjaan::all();
        $data_kar = Karyawan::where('email', auth()->user()->email)->first();
        if ($data_kar != null) {
            if ($data_kar->grade_karyawan == 'B') {
                $data = Pekerjaan::where('status', 1)->whereIn('pekerjaan_grade', ['B', 'C'])->get();
            } else if ($data_kar->grade_karyawan == 'C') {
                $data = Pekerjaan::where('status', 1)->whereIn('pekerjaan_grade', ['C'])->get();
            } else if ($data_kar->grade_karyawan == 'D') {
                $data = Pekerjaan::where('status', 1)->whereIn('pekerjaan_grade', ['D'])->get();
            } else  {
                $data = Pekerjaan::where('status', 1)->get(); // Ubah ini dengan model dan query yang sesuai
            }
        } else   {
            $data = Pekerjaan::where('status', 1)->get();
        }
        
        $data_karyawan = Karyawan::all();
        $timketinggian = TimKetinggan::with('karyawan')->get();

        return view('pages.pekerjaan.pekerjaan', [
            'data_pekerjaan' => $data,
            'data_karyawan' => $data_karyawan,
            'data_tim' => $timketinggian

        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $data_pekerjaan = new Pekerjaan();
        $data_pekerjaan->pekerjaan_lokasi = $request->pekerjaan_lokasi;
        $data_pekerjaan->pekerjaan_diskripsi = $request->pekerjaan_deskripsi;
        $data_pekerjaan->isi_tanggal = $request->isi_tanggal;
        $data_pekerjaan->pekerjaan_grade = $request->pekerjaan_grade;
        $data_pekerjaan->save();

        return back();
    }
    public function isiform($id)
    {
     
          $data = Pekerjaan::where('id',$id)->get();
            $data_karyawan = Karyawan::all();
        //  dd($data);
        return view('pages.pekerjaan.isiform', [
            'data_pekerjaan' => $data,
            'data_karyawan' => $data_karyawan,

        ]);
      
       
    }
}
