@extends('layouts.index')

@section('content')
<div class="main-content">
    <div class="ml-2 mt-2">
        @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 4)
            <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Tambah Pemberitahuan</button>
        @endif
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
                <div class="card">
                    <div class="card-header">
                        <h4>Pemberitahuan Pekerjaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-invoice">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Lokasi Pekerjaan</th>
                                        <th>Diskripsi Pekerjaan</th>
                                        <th>Tanggal Pelaksanaan</th>
                                        <th>Grade Pekerjaan</th>
                                        @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 5)
                                        <th class="text-center">Opsi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data_pekerjaan as $i => $data)
                                    <tr>
                                        <td class="p-0 text-center">{{ $i + 1 }}</td>
                                        <td class="font-weight-600">{{ $data->pekerjaan_lokasi }}</td>
                                        <td class="font-weight-600">{{ $data->pekerjaan_diskripsi }}</td>
                                        <td class="font-weight-600">{{ $data->isi_tanggal }}</td>
                                        <td class="font-weight-600">{{ $data->pekerjaan_grade }}</td>
                                        @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 5)
                                        <td>
                                            <a class="btn btn-primary"  href="pekerjaan/isiform/{{ $data->id }}">Isi Form</a>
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
                    <form class="" action="{{ route('pekerjaan.insert') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label>Lokasi pekerjaan</label>
                            <input type="text" name="pekerjaan_lokasi" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Diskripsi Pekerjaan</label>
                            <textarea class="form-control" name="pekerjaan_deskripsi" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="datetime-local" name="isi_tanggal" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Grade Pekerjaan</label>
                            <select name="pekerjaan_grade" class="form-control" id="">
                                <option value="">PILIH</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        {{-- <div class="form-group">
                            <label>Pilih anggota</label>
                            <select class="select2" name="anggota[]" multiple="multiple"
                                data-dropdown-css-class="select2-green" data-placeholder="Pilih unit tekait"
                                style="width: 100%;" id="uanggota[]">
                                @foreach ($data_karyawan as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}

                                    </option>
                                @endforeach
                            </select>
                        </div> --}}
                        
                        <button type="submit" class="btn btn-primary m-t-15 waves-effect" id="save">Submit</button>
                    </form>
                </div>
            </div>
        </div>
</div>



<div class="modal fade" id="modalisiform" tabindex="-1" role="dialog" aria-labelledby="formModal"
aria-hidden="true">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="formModal">Form Surat Izin Baru</h5>
            <button data-dismiss="modal" type="button" data-toggle="tooltip" title="close"><span>X</span></button>
        </div>
        <div class="modal-body">
            <form class="" action="{{ route('ketinggian.insert') }}" method="post">
                @csrf
                <div class="form-group">
                    <label>Lokasi pekerjaan</label>
                    <input type="text" name="lokasi_pekerjaan" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Diskripsi_pekerjaan</label>
                    <textarea class="form-control" name="deskripsi_pekerjaan" required></textarea>
                </div>

                <div class="form-group">
                    <label for="">Alat pelindung ketinggian</label>
                    <select name="alat_pelindung_jatuh" id="">
                        <option value="">PILIH</option>
                        <option value="RESTRAINT">RESTRAINT</option>
                        <option value="ARREST">ARREST</option>
                        <option value="BOTH">BOTH</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="datetime-local" name="tanggal" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="">1. Apakah bekerjs di ketinggian didekat diperlukan untuk
                        menyelesaikan
                        pekerjaan?</label>
                    <select name="pertanyaan_1" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">2. Apakah cuaca mendukung untuk menyelesaikan pekerjaan
                        dimaksud?</label>
                    <select name="pertanyaan_2" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">3. Apakah pekerjaan tersebut telah dikomunikasikan dengan penanggung
                        jawab/sponsor?</label>
                    <select name="pertanyaan_3" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">4. Apakah JSA pekerjaan ini telah dibuat?</label>
                    <select name="pertanyaan_4" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">5. Apakah personil yang bekerja atau mengoprasikan alat menerima
                        instruksi, dan pelatihan yang cukup?</label>
                    <select name="pertanyaan_5" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">6. Apakah personil yang bekerja di ketinggian sudah menggunakan helm
                        dengan chan straps?</label>
                    <select name="pertanyaan_6" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">7. Apakah sistem tali penyandang dua rangkap digunakan jika perlu
                        melepas dan memasangkan di ketinggian?</label>
                    <select name="pertanyaan_7" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">8. Apakah semua alat pelindung jatuh sudah diberi tag tanggal
                        inspeksi?</label>
                    <select name="pertanyaan_8" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">9. Apakah semua anchor point dari alat penahan jatuh tunggal mampu
                        menahan beban 15 kn?</label>
                    <select name="pertanyaan_9" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">10. apakah semua platform kerja ketinggian, kotak lift, dan kotak
                        kerja sudah sesuai dengan standard?</label>
                    <select name="pertanyaan_10" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">11. Apakah petugas yang akan mengoprasikan EWP sudah mempunyai
                        sertifikasi?</label>
                    <select name="pertanyaan_11" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">12. Sudahkah dibuat zona eksklusif dibawah area pekerjaan dengan
                        memasang barikade atau jaring pengaman?</label>
                    <select name="pertanyaan_12" class="form-control" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">13. Sdahkah dibuat zona eksklusif dibawah area pekerjaan dengan
                        memasang barikade atau jaring pengaman?</label>
                    <select name="pertanyaan_13" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">14. Apakah sudah ada rencana respon darurat dan dikomunikasikan jika
                        ada orang yang jatuh?</label>
                    <select name="pertanyaan_14" class="form-control" id="">
                        <option value="">PILIH</option>
                        <option value="IYA">IYA</option>
                        <option value="TIDAK">TIDAK</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih anggota</label>
                    <select class="select2" name="anggota[]" multiple="multiple"
                        data-dropdown-css-class="select2-green" data-placeholder="Pilih unit tekait"
                        style="width: 100%;" id="uanggota[]">
                        @foreach ($data_karyawan as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}

                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="close btn btn-primary m-t-15 waves-effect" id="save">Submit</button>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
