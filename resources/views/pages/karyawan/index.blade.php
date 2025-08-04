@extends('layouts/index')

@section('content')
    <div class="main-content">
        <div class="ml-2 mt-2">
            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 4)
                <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Tambah
                    Karyawan</button>
            @endif
        </div>
        <section class="section">
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                    <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Data Karyawan</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-invoice">
                                <table class="table table-striped" id="karyawan-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>Nik</th>
                                            <th>Nama</th>
                                            <th>Departemen</th>
                                            <th>Grade Karyawan</th>
                                            @if (Auth::user()->role_id == 4  || Auth::user()->role_id == 1)
                                            <th class="text-center">Opsi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_karyawan as $i => $k)
                                            <tr>
                                                <td class="p-0 text-center">{{ $i + 1 }}</td>
                                                <td class="font-weight-600">{{ $k->nik }}</td>
                                                <td class="font-weight-600">{{ $k->nama }}</td>
                                                <td class="text-truncate">{{ $k->departemen }}</td>
                                                <td class="text-truncate">{{ $k->grade_karyawan }}</td>
                                                @if (Auth::user()->role_id == 4  || Auth::user()->role_id == 1)
                                                <td>
                                                    <a class="btn btn-primary" href="admin/karyawan/edit/{{ $k->id }}">Edit</a>
                                                </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModal">Form Tambah Data Karyawan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;  </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('karyawan.save') }}">
                            @csrf
                            <input type="hidden" name="karyawan_id">
                            <div class="form-group">
                                <label>Nik</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="nik">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Nama</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class=" fa fa-user"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="nama">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Departemen</label>
                                <div class="input-group-prepend">
                                    <select class="form-control" name="departemen">
                                       <option value="">PILIH</option>
                                       <option value="CS support">CS support</option>
                                       <option value="Dispatch">Dispatch</option>
                                       <option value="Finance & Accounting">Finance & Accounting</option>
                                       <option value="HRGA & Supporting">HRGA & Supporting</option>
                                       <option value="IT Corp (under KPN">IT Corp (under KPN)</option>
                                       <option value="Maintenance">Maintenance</option>
                                       <option value="PLANT">PLANT</option>
                                       <option value="Procurement">Procurement</option>
                                       <option value="Quality control">Quality control</option>
                                       <option value="SHE">SHE</option>
                                       <option value="Warehouse">Warehouse</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Grade Karyawan</label>
                                <div class="input-group-prepend">
                                    <select class="form-control" name="grade_karyawan">
                                       <option value="">PILIH</option>
                                       <option value="A">A</option>
                                       <option value="B">B</option>
                                       <option value="C">C</option>
                                       <option value="D">D</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class=" fa fa-save btn btn-primary m-t-15 waves-effect"> Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#karyawan-table').DataTable();
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.select-jenis-kelamin').select2();
        });
    </script>
@endpush
