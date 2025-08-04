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

class KetinggianController extends Controller
{
    public function index()
    {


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
    public function store(Request $request)
    {
        $data_ketinggian = new Ketinggian();
        $data_ketinggian->lokasi_pekerjaan = $request->lokasi_pekerjaan;
        $data_ketinggian->deskripsi_pekerjaan = $request->deskripsi_pekerjaan;
        $data_ketinggian->restraint = $request->restraint;
        $data_ketinggian->arrest = $request->arrest;
        $data_ketinggian->both = $request->both;
        $data_ketinggian->tanggal_in = $request->tanggal;
        $data_ketinggian->pertanyaan_1 = $request->pertanyaan_1;
        $data_ketinggian->pertanyaan_2 = $request->pertanyaan_2;
        $data_ketinggian->pertanyaan_3 = $request->pertanyaan_3;
        $data_ketinggian->pertanyaan_4 = $request->pertanyaan_4;
        $data_ketinggian->pertanyaan_5 = $request->pertanyaan_5;
        $data_ketinggian->pertanyaan_6 = $request->pertanyaan_6;
        $data_ketinggian->pertanyaan_7 = $request->pertanyaan_7;
        $data_ketinggian->pertanyaan_8 = $request->pertanyaan_8;
        $data_ketinggian->pertanyaan_9 = $request->pertanyaan_9;
        $data_ketinggian->pertanyaan_10 = $request->pertanyaan_10;
        $data_ketinggian->pertanyaan_11 = $request->pertanyaan_11;
        $data_ketinggian->pertanyaan_12 = $request->pertanyaan_12;
        $data_ketinggian->pertanyaan_13 = $request->pertanyaan_13;
        $data_ketinggian->pertanyaan_14 = $request->pertanyaan_14;
        $data_ketinggian->user_id = Auth::id();
        $data_ketinggian->save();
        $tags = $request->input('anggota');
        $last_ketinggian = Ketinggian::latest()->first();
        
        $id = $request->id;
        $ustatus = Pekerjaan::find($id);
        $ustatus->update([
            'status' => '0'
        ]);
        foreach ($tags as $value) {
            $tim = new TimKetinggan();
            $tim->karyawan_id  = $value;
            $tim->ketinggian_id = $last_ketinggian->id;
            $tim->save();
        }

        return redirect('admin/ketinggian');
    }

    public function jawabanid($id)
    {
        $data = Ketinggian::find($id);

        return response()->json($data);
    }
    // SETUJU
    public function vspvs($id)
    {
        $data_ketinggian = Ketinggian::find($id);
        $data_ketinggian->update([
            'status_spv' => 'SETUJU'
        ]);
        return redirect()->back()->with('success', 'Data berhasil disetujui.');
    }


    public function vmngs($id)
    {
        // dd('a');
        $data_ketinggian = Ketinggian::find($id);
        // $barang = barang::where('id', 1)->first();
        // $barang->both =   $barang->both - $data_ketinggian->both;
        // $barang->restraint =   $barang->restraint - $data_ketinggian->restraint;
        // $barang->arrest =   $barang->arrest - $data_ketinggian->arrest;
        // $barang->save();

        $data_ketinggian->update([
            'status_manager' => 'SETUJU'
        ]);
        return redirect()->back()->with('success', 'Data berhasil disetujui.');
    }

    public function vhses($id)
    {
        $data_ketinggian = Ketinggian::find($id);
        

        $data_ketinggian->update([
            'status_hse' => 'SETUJU'
        ]);
        return redirect()->back()->with('success', 'Data berhasil disetujui.');
    }

    // TOLAK
    public function vspvt($id)
    {
        $data_ketinggian = Ketinggian::find($id);
        $data_ketinggian->update([
            'status_spv' => 'TOLAK'
        ]);
        return redirect()->back()->with('success', 'Data berhasil ditolak.');
    }

    public function vmngt($id)
    {
        $data_ketinggian = Ketinggian::find($id);
        $data_ketinggian->update([
            'status_manager' => 'TOLAK'
        ]);
        return redirect()->back()->with('success', 'Data berhasil ditolak.');
    }

    public function vhset($id)
    {
        $data_ketinggian = Ketinggian::find($id);
        $data_ketinggian->update([
            'status_hse' => 'TOLAK'
        ]);
        return redirect()->back()->with('success', 'Data berhasil ditolak.');
    }

    public function delete($id)
    {

        $data_ketinggian = Ketinggian::where('id', $id)
            ->delete();

        return redirect()->route('ketinggian.index')->with('success', 'Data berhasil dihapus.');
    }

    public function disetujui()
    {
        $data = Ketinggian::where('status_spv', 'SETUJU')->where('status_manager', 'SETUJU')->where('status_hse', 'SETUJU')->get();
        $data_karyawan = Karyawan::all();
        $timketinggian = TimKetinggan::with('karyawan')->get();
        return view('pages.permohonanKetinggian.disetujui', [
            'data_ketinggian' => $data,
            'data_karyawan' => $data_karyawan,
            'data_tim' => $timketinggian
        ]);
    }

    public function ditolak()
    {
        $data = Ketinggian::where('status_spv', '!=', 'SETUJU')->where('status_manager', '!=', '')->where('status_hse', '!=', '')->get();
        $data_karyawan = Karyawan::all();
        $timketinggian = TimKetinggan::with('karyawan')->get();
        return view('pages.permohonanKetinggian.ditolak', [
            'data_ketinggian' => $data,
            'data_karyawan' => $data_karyawan,
            'data_tim' => $timketinggian
        ]);
    }

    public function progres()
    {   
        // dd($data_progres);
        $data_karyawan = Karyawan::all();
        $data_progres = Progres::all();
        $data_pekerjaan = Pekerjaan::with('pekerjaan')->where('id')->get();
        return view('pages.permohonanKetinggian.progres', ['data_pekerjaan' => $data_pekerjaan,  'data_karyawan' => $data_karyawan,]);
    }
    public function store_progres(Request $request)
    {
        //dd($request->all());
        $data_progres = new Ketinggian();
        $data_progres->progres_nama = $request->progres_nama;
        $data_progres->progres_long = $request->progres_long;
        $data_progres->progres_laat = $request->progres_laat;
        $data_progres->progres_dokumen_foto = $request->progres_dokumen_foto;
        $data_progres->progres_keterangan = $request->progres_keterangan;
        $data_progres->save();

        return back();
    }

    
    public function lapprogres($id)
    {   
        // dd('a');
        $data = Ketinggian::where('id',$id)->get();
        $data_karyawan = Karyawan::all();
        $data_barang = Barang::all();
        $data_progres = Progres::all();
        return view('pages.permohonanKetinggian.lapprogres', ['data_ketinggian' => $data_ketinggian,  'data_karyawan' => $data_karyawan, 'data_barang' => $data_barang, 'data_progres' => $data_progres]);
    }
}
