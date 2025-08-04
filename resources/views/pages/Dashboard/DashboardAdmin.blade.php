@extends('layouts/index')

@section('content')
<div class="main-content">
    <section class="section">

            {{-- Card Permohonan Izin --}}
            <div class="card-body col-md-4" style="height: 100%">
                <div class="card l-bg-cyan-dark">
                    <div class="card-statistic-3">
                        <div class="card-icon card-icon-large"><i class="fa fa-briefcas"></i></div>
                        <div class="card-content">
                            <h4 class="card-title">Pekerjaan Baru</h4>
                            <div class="row">
                                <div class="col-10">
                                    <div class="progress mt-1 mb-1" data-height="8">
                                        <div class="progress-bar l-bg-green" role="progressbar" data-width='{{ $ketinggian }}%' aria-valuenow='100%'
                                            aria-valuemin="0" aria-valuemax="5"></div>
                                    </div>
                                </div>
                                <div class="col-2">  <h1>{{ $ketinggian }}</h1></div>
                            </div>
                            <p class="mb-0 text-sm">
                                <span class="mr-1"><i class="fas fa-eye"></i></span>
                                <a href="{{route('pekerjaan.index')}}" class="text-white">View Detail</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
           
        
            {{-- Card Permohonan Disetujui --}}
            <div class="card-body col-md-4" style="height: 100%">
                <div class="card l-bg-purple-dark">
                    <div class="card-statistic-3">
                        <div class="card-icon card-icon-large"><i class="fa fa-briefcas"></i></div>
                        <div class="card-content">
                            <h4 class="card-title">Permohonan Izin</h4>
                            <div class="row">
                                <div class="col-10">
                                    <div class="progress mt-1 mb-1" data-height="8">
                                        <div class="progress-bar l-bg-green" role="progressbar" data-width='{{ $ketinggian }}%' aria-valuenow='100%'
                                            aria-valuemin="0" aria-valuemax="5"></div>
                                    </div>
                                </div>
                                <div class="col-2">  <h1>{{ $ketinggian }}</h1></div>
                            </div>
                            <p class="mb-0 text-sm">
                                <span class="mr-1"><i class="fas fa-eye"></i></span>
                                <a href="{{route('ketinggian.index')}}" class="text-white">View Detail</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>


        {{-- @endforeach --}}
        {{-- <div class="row">
        <div class="col-12 col-sm-12 col-lg-12">
            <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
            <div class="card">
            <div class="card-header">
                <h4>Permohonan Terbaru</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive table-invoice">
                <table class="table table-striped">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Lokasi Pekerjaan</th>
                        <th>Deskripsi Pekerjaan</th>
                        <th>Alat Yang Dibutuhkan</th>
                        <th>Tanggal Start</th>
                        <th>Durasi</th>
                        <th>Tanggal End</th>
                        <th>Status</th>
                        @if ( Auth::user()->role_id == 1)
                        <th>Notif Send</th>
                        @endif
                    </tr>
                    @foreach ($data_ketinggian as $i => $data)
                    <tr>
                        <td class="p-0 text-center">{{ $i + 1 }}</td>
                        <td class="font-weight-600">{{ $data->lokasi_pekerjaan }}</td>
                        <td class="font-weight-600">{{ $data->deskripsi_pekerjaan }}</td>
                        <td class="font-weight-600">{{ $data->alat_pelindung_jatuh }}</td>
                        <td class="font-weight-600">{{ $data->tanggal_in }}</td>
                        <td class="font-weight-600">
                            @if ($data->durasi)
                                {{ $data->durasi }} Jam
                            @endif
                        </td>
                        <td class="font-weight-600">{{ $data->tanggal_out }}</td>
                        <td class="font-weight-600">
                            @if (
                                $data->pertanyaan_1 == 'IYA' &&
                                    $data->pertanyaan_2 == 'IYA' &&
                                    $data->pertanyaan_3 == 'IYA' &&
                                    $data->pertanyaan_4 == 'IYA' &&
                                    $data->pertanyaan_5 == 'IYA' &&
                                    $data->pertanyaan_6 == 'IYA' &&
                                    $data->pertanyaan_7 == 'IYA' &&
                                    $data->pertanyaan_8 == 'IYA' &&
                                    $data->pertanyaan_9 == 'IYA' &&
                                    $data->pertanyaan_10 == 'IYA' &&
                                    $data->pertanyaan_11 == 'IYA' &&
                                    $data->pertanyaan_12 == 'IYA' &&
                                    $data->pertanyaan_13 == 'IYA' &&
                                    $data->pertanyaan_14 == 'IYA')
                                AKTIF
                            @else
                                TIDAK AKTIF
                            @endif
                            {{-- <td >
                            @if ( Auth::user()->role_id == 1)
                                @if ($data->status_kirim == 0)
                                <form action="{{ route('send-email') }}" method="POST">
                                    @csrf
                                    <input type=hidden name="send_email" value="{{ $data->id }}">
                                   
                                    <button type="submit" id="Btn" class="btn btn-action bg-purple mr-1 d-flex justify-content-center" onclick="myFunction()">Kirim email</button>
                                    {{-- <button class="btn btn-action bg-purple mr-1 d-flex justify-content-center" data-toggle="modal" data-target="send_email">Kirim email</button> --}}
                                {{-- </form>
                                @else
                              

                                <form action="{{ route('send-email') }}" method="POST">
                                <button type="button" id="Btn" class="btn btn-action bg-red mr-1  justify-content-center" disabled onclick="myFunction()" data-toggle="tooltip" title="data sudah terkirim">Sudah Kirim <div class="badge badge-white">{{ $data->status_kirim }}</div></button>
                                
                             
                                    @csrf


                                    <input type=hidden name="send_email" value="{{ $data->id }}">
                                    <button type="submit" id="Btn" class="btn btn-action bg-warning mr-1  justify-content-center" onclick="myFunction()"><i class="fa fa-undo" data-toggle="tooltip" title="Kirim Ulang"></i></buztton> --}}
                            {{-- </form>
                     
                                @endif
                            @endif
                            </td> --}}
                        {{-- </td>
                        @endforeach
                    </td>
                </table>
                </div>
            </div>
            </div>
        </div>
        </div> --}}
    {{-- </section>
        </div>
    </div>
</div> --}} 
</div>
@endsection
