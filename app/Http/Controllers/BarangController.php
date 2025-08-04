<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\barang;
use App\Models\ketinggian;

class BarangController extends Controller
{
    public function index()
    {
        $data = barang::all();
        $data_barang = barang::all();
        $data_ketinggian = Ketinggian::all();
        return view('pages.barang.barang',[
            'data'=> $data,
            'data_barang'=> $data_barang,
            'data_ketinggian'=> $data_ketinggian,
        ]);
    }

    public function store(Request $request)
{
    // Cari data yang ada di tabel berdasarkan ID atau kriteria tertentu
    
    $data_barang = barang::find(1); // Ubah '1' dengan ID atau kriteria lain yang sesuai
    ([
		'arrest' => $request->arrest,
		'restraint' => $request->restraint,
        'both' =>$request->both,

	]);
	// alihkan halaman ke halaman pegawai
	return redirect('admin/barang');
        $data_barang->save();
}
}
