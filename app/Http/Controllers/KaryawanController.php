<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {

        $data = Karyawan::all();
        $data_karyawan = Karyawan::all();
        return view('pages.karyawan.index',[
            'data_ketinggian'=> $data,
            'data_karyawan'=> $data_karyawan,

        ]);
    }
    public function karyawanedit($id)
{
    $data_karyawan = DB::table('karyawan')->where('id',$id)->get();

    return view('pages/karyawan/edit', ['karyawan' => $id,'data_karyawan' => $data_karyawan]);
}

public function karyawanupdate(Request $request)
{
	DB::table('karyawan')->where('id',$request->id)->update([
		'nama' => $request->nama,
		'nik' => $request->nik,
        'departemen' =>$request->departemen,
        'grade_karyawan' =>$request->grade_karyawan
	]);
	// alihkan halaman ke halaman pegawai
	return redirect('admin/karyawan');
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int  ($id)
     * @return \Illuminate\Http\Response
     */
    public function karyawansave(request $request)
    {

        $namaemail = $request->nama;
        $gabung = strtolower(str_replace(' ', '', $namaemail));
        $email = $gabung . '@gmail.com';
        // dd($email);

        Karyawan::create([
            'id'     => $request->id,
            'nik'     => $request->nik,
            'nama'   => $request->nama,
            'departemen'   => $request->departemen,
            'grade_karyawan' => $request->grade_karyawan,
            'email' => $email
            ]);

        User::create([
            'name' =>  $request->nama,
            'email' => $email,
            'password' => Hash::make($gabung . $request->nik),
            'role_id' => 5
        ]);
            return redirect()->back()->with('success', 'Data berhasil ditambahkan');


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
}
