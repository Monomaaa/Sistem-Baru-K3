@extends('layouts/index')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="row">
            <div class="col-12">
                <!-- Flash Message -->
                @if(Session::has('success'))
                <div id="flash-data" data-flashdata="{{ Session::get('success') }}" class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
                @endif

                <!-- Card: Surat Izin -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Surat Izin</h4>
                    </div>
                    <div class="card-body">
                        <p>Data surat izin akan ditampilkan di sini.</p>
                    </div>
                </div>

                <!-- Card: Barang -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Barang</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Restraint (pcs)</th>
                                    <th>Arrest (pcs)</th>
                                    <th>Both (pcs)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data_ketinggian as $i => $data)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $data->tanggal_in }}</td>
                                    <td>{{ $data->restraint }}</td>
                                    <td>{{ $data->arrest }}</td>
                                    <td>{{ $data->both }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cards: Progres Karyawan -->
                @foreach ($data_progres as $i => $data)
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Progres Karyawan - {{ $data->progres_nama }}</h4>
                    </div>  
                    <div class="card-body">
                        <p>Status: {{ $data->status }}</p>
                        <p>Progres: {{ $data->progres }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
