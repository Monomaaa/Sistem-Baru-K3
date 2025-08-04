@extends('layouts/index')

@section('content')
<div class="main-content" style="min-height: 562px;">
    <section class="section">
      <div class="section-body">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12">
              <form action="{{ route('karyawan.update') }}" method="POST" >
                @csrf
                @foreach ($data_karyawan as $k)
                <div class="card">
                  <div class="card-header">
                    <h4><i class="fa fa-edit"></i>  Form Edit Karyawan</h4>
                  </div>
                  <div class="card-body">
                      <div class="form-group">
                        <label>NIK</label>
                        <input type="text" class="form-control" name="nik" value="{{ $k->nik }}">
                      </div>
                    <div class="form-group">
                      <label>Nama Lengkap</label>
                      <input type="hidden" class="form-control" name="id" value="{{ $k->id }}">
                      <input type="text" class="form-control" name="nama" value="{{ $k->nama }}">
                    </div>
                    <div class="form-group">
                        <label>Departemen</label>
                        <div class="input-group-prepend">
                            <select class="form-control" name="departemen">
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
                    @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 )
                    <div class="form-group">
                      <label>Grade Karyawan</label>
                      <div class="input-group-prepend">
                        <select class="form-control" name="grade_karyawan">
                           <option value="A">A</option>
                           <option value="B">B</option>
                           <option value="C">C</option>
                           <option value="D">D</option>
                        </select>
                      </div>
                    @else
                    <div class="form-group">
                      <label>Grade Karyawan</label>
                      <input type="text" class="form-control" name="grade_karyawan" value="{{ $k->grade_karyawan }}" readonly>
                    </div>
                    @endif


                  <div class="card-footer text-right">
                    <button class="btn btn-primary mr-1" type="submit"><i class="fa fa-save"></i> Submit</button>
                  </div>
                </div>
                @endforeach
              </form>
            </div>
          </div>
      </div>
    </section>
  </div>
  @endsection
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>


@endpush
