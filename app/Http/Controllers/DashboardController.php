<?php

namespace App\Http\Controllers;
use App\Mail\SendMail;
use App\Models\Ketinggian;
use App\Models\Pekerjaan;
use App\Models\arang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;



class DashboardController extends Controller
{
    public function index()
    {
{
    $ketinggian = ketinggian::count();
    $data = Ketinggian::where('status_spv','SETUJU')->where('status_manager','SETUJU')->where('status_hse','SETUJU')->get();


    $pekerjaan = pekerjaan::count('status',1);
    $data = Pekerjaan::where('status',1)->get();

    

    $data_ketinggian = Ketinggian::all();
    $data_pekerjaan = Pekerjaan::where('pekerjaan_grade')->get();
    // dd($request->all())
    // $data_pekerjaan = Pekerjaan::all();
    return view('pages.dashboard.DashboardAdmin', compact('data_ketinggian', 'ketinggian'));
}
    }

    public function sendEmail(Request $request)
    {
        // dd($request->all());
        // $data = [
        //     'cok'
        // ];
        $data_ketinggian = Ketinggian::find($request->send_email);

    // Kirim email dengan Mailable
    Mail::to('tryrafli@gmail.com')->send(new SendMail($data_ketinggian));

$data_ketinggian->increment('status_kirim');
    
    

    return redirect('admin/dashboard')->with('success', 'Email berhasil dikirim.');
     }

  
    }

