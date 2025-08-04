<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Karyawan;
use App\Models\Ketinggian;
use App\Models\TimKetinggan;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class SendMail extends Mailable
{

    public function __construct()
{
    $data = Ketinggian::all();
    $data_karyawan = Karyawan::all();
}
    use Queueable, SerializesModels;



    public function build(Request $request)
    {
        // dd($request->all());
     
        $data = Ketinggian::where('id',$request->send_email)->first();      
     
        return $this->view('emails.send-email')
        ->with(['data' => $data]);
    }
}
