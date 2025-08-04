@extends('layouts/index')

@section('content')
<div class="main-content">
    <div class="ml-2 mt-2">
        @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 6)
            <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Update Jumlah Barang</button>
        @endif
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-sm-12 col-lg-12">
                <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
                <div class="card">
                    <div class="card-header">
                        <h4>Stok Barang</h4>
                    </div>
                    <div class="table-responsive table-invoice d-flex align-items-center justify-content-between">
                        <table class="table table-striped" id="#">
                            <tr>
                                <th></th>
                                <th>Restraint</th>
                                <th>Arrest</th>
                                <th>Both</th>
                            </tr>
                            @foreach ($data_barang as $i => $data)
                            <tr>
                            <th></th>
                            <td class="font-weight-600">{{ $data->restraint }} pcs</td>
                            <td class="font-weight-600">{{ $data->arrest }} pcs</td>
                            <td class="font-weight-600">{{ $data->both }} pcs</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Barang Keluar</h4>
                    </div>
                    <div class="table-responsive table-invoice d-flex align-items-center justify-content-between">
                        <table class="table table-striped" id="#">
                            <tr>
                                <th class="text-center">No</th>
                                <th>Tanggal</th>
                                <th>Restraint</th>
                                <th>Arrest</th>
                                <th>Both</th>
                            </tr>
                            @foreach ($data_ketinggian as $i => $data)
                            <tr>
                            <td class="p-0 text-center">{{ $i + 1 }}</td>
                            <td class="font-weight-300">{{ $data->tanggal_in }}</td>
                            <td class="font-weight-600">{{ $data->restraint }} pcs</td>
                            <td class="font-weight-600">{{ $data->arrest }} pcs</td>
                            <td class="font-weight-600">{{ $data->both }} pcs</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
</div>
</section>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModal">Form Pekerjaan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;  </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="" action="{{ route('barang.insert') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label>ARREST</label>
                            <input name="arrest" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label>BOTHH</label>
                            <input  name="both" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label>RESTRAINT</label>
                            <input  name="restraint" required class="form-control">
                        </div>
                        
                        <button type="submit" class="btn btn-primary m-t-15 waves-effect" id="save">Submit</button>
                    </form>
                </div>
            </div>
        </div>
</div>
@endsection
