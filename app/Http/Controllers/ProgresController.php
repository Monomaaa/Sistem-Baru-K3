<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\Karyawan;
use App\Models\Ketinggian;
use App\Models\Pekerjaan;
use App\Models\TimKetinggan;
use App\Models\Progres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgresController extends Controller
{
    public function index()
    {

dd('a');
        $data = Ketinggian::orderBy('id', 'desc')->get();
        $data_karyawan = Karyawan::all();
        $timketinggian = TimKetinggan::with('karyawan')->get();
        // dd($timketinggian);
        return view('pages.izin_ketinggian.index', [
            'data_ketinggian' => $data,
            'data_karyawan' => $data_karyawan,
            'data_tim' => $timketinggian


        ]);
    }

    public function progres()
    {   
        dd('a');
        $data_karyawan = Karyawan::all();
        $data_pekerjaan = Pekerjaan::with('pekerjaan')->where('id')->get();
      
        return view('pages.permohonanKetinggian.progres', ['data_pekerjaan' => $data_pekerjaan,  'data_karyawan' => $data_karyawan,]);
    }
    public function store(Request $request)
    {
        
        $data_progres = new Progres();
        $data_progres->progres_nama = $request->progres_nama;
        $data_progres->progres_long = $request->progres_long;
        $data_progres->progres_laat = $request->progres_laat;
        $data_progres->progres_dokumen_foto =  $file_path = storage_path('app/public/banner/15751609757424.jpg');
        if (file_exists($file_path)) {
            $data_progres->progres_dokumen_foto = $file_path;
        } else {
            // Handle jika file tidak ditemukan
            // Misalnya, berikan nilai default atau tampilkan pesan kesalahan
            print_r('tot');
        }
        $file_url = asset('storage/banner/15751609757424.jpg');
        $data_progres->progres_dokumen_foto = $file_url;
        $data_progres->progres_keterangan = $request->progres_keterangan;
        $data_progres->updated_at = now();
        $data_progres->save();

        return back();
    }
    
}
