@extends('layouts/index')

@section('content')
@section('content')
<div class="main-content" style="min-height: 562px;">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <form action="{{ route('ketinggian.insert') }}" method="POST">
                        @csrf
                        @foreach ($data_pekerjaan as $k)
                        <input type="hidden" name="id" value="{{ $k->id }}" readonly>
                        <div class="form-group">
                            <label>Lokasi pekerjaan</label>
                            <input type="text" name="lokasi_pekerjaan" value="{{ $k->pekerjaan_lokasi }}" required class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label>Diskripsi_pekerjaan</label>
                            <textarea class="form-control" name="deskripsi_pekerjaan"  required readonly>{{ $k->pekerjaan_diskripsi }} </textarea>
                        </div>
                        <div class="form-group">
                            <label for="">Jumlah alat pelindung ketinggian yang dibutuhkan :  </label>
                            <label> RESTRAINT
                            <input type="number" name="restraint" required class="form-control"></label>
                            <label> ARREST
                            <input type="number" name="arrest" required class="form-control"></label>
                            <label> BOTH
                            <input type="number" name="both" required class="form-control"></label>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="text" name="tanggal" value="{{ $k->isi_tanggal }}" required readonly class="form-control">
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
                              <option value="{{ $item->id }}">{{ $item->nama }} - <label>{{ $item->nik }}</label> - <label>{{ $item->grade_karyawan }}</label> 
                              </option>
                              @endforeach
                          </select>
                      </div>
                        @endforeach
                        <button type="submit" class="btn btn-primary m-t-15 waves-effect" id="save">Submit</button>
                    </form>
                </div>
            </div>
        </div>
     
        
</div>
</div>
</div>
</section>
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