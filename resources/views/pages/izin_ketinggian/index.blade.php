@extends('layouts/index')

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                    <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Data Permohonan Izin Kerja Ketinggian</h4>
                            <div>
                                <input type="text" id="search-input" class="form-control" placeholder="Cari">
                            </div>
                        </div>
                        <div class="table-responsive table-invoice d-flex align-items-center justify-content-between">
                            <table class="table table-striped" id="ketinggian-table">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Lokasi Pekerjaan</th>
                                    <th>Deskripsi Pekerjaan</th>
                                    <th>Alat Yang Dibutuhkan</th>
                                    <th>Tanggal Start</th>
                                    <th>Durasi</th>
                                    <th>Tanggal End</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Anggota</th>
                                    <th class="text-center">VerifSpv</th>
                                    <th class="text-center">VerifShe</th>
                                    <th class="text-center">VerifMng</th>
                                    @if (Auth::user()->role_id == 1)
                                    <th class="text-center">Opsi</th>
                                    @else
                                    @endif
                                </tr>

                                @foreach ($data_ketinggian as $i => $data)
                                <tr>
                                    <td class="p-0 text-center">{{ $i + 1 }}</td>
                                    <td class="font-weight-600">{{ $data->lokasi_pekerjaan }}</td>
                                    <td class="font-weight-600">{{ $data->deskripsi_pekerjaan }}</td>
                                    <td class="font-weight-500">
                                        <div>
                                            <button class="btn btn-link chevron collapsed" type="button"
                                                    data-toggle="collapse" data-target="#restraint-arrest-both"
                                                    onclick="rotateChevron(this)">
                                                <span>Lihat</span>
                                                <i class="fa fa-chevron-down chevron"></i>
                                            </button>
                                            <div class="collapse" id="restraint-arrest-both">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="mb-2">
                                                        Restraint: {{ $data->restraint }} pcs
                                                    </li>
                                                    <li class="mb-2">
                                                        Arrest: {{ $data->arrest }} pcs
                                                    </li>
                                                    <li class="mb-2">
                                                        Both: {{ $data->both }} pcs
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-600">{{ $data->tanggal_in }}</td>
                                    <td class="font-weight-600">
                                        @if ($data->durasi)
                                        {{ $data->durasi }} Jam
                                        @endif
                                    </td>
                                    <td class="font-weight-600">{{ $data->tanggal_out }}</td>

                                    <td class="font-weight-600 text-center" id="status-col-{{ $data->id }}">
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
                                        <a class="btn-success btn-link jawaban" data-id="{{ $data->id }}">
                                            
                                        </a>
                                        @else
                                        <a class="btn-danger btn-link jawaban" data-id="{{ $data->id }}">
                                            TIDAK AKTIF
                                        </a>
                                        @endif

                                    </td>
                                    <td class="font-weight-600 text-center">
                                        <div>
                                            <button class="btn btn-link chevron collapsed" type="button"
                                                    data-toggle="collapse" data-target="#team-members-{{ $data->id }}"
                                                    onclick="rotateChevron(this)">
                                                <span>Lihat</span>
                                                <i class="fa fa-chevron-down chevron"></i>
                                            </button>
                                            <div class="collapse" id="team-members-{{ $data->id }}">
                                                <div>
                                                    <ul class="list-unstyled mb-0">
                                                        <?php foreach ($data_tim->where('ketinggian_id', $data->id,) as $tim) { ?>
                                                        <li class="mb-2 d-flex flex-wrap align-items-start">
                                                            <span><?= $tim->karyawan->nama ?> (<?= $tim->karyawan->nik ?>)</span>
                                                        </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-600">
                                        @if (Auth::user()->role_id == 4 || Auth::user()->role_id == 1)
                                        <div class="btn-group d-flex align-items-center justify-content-between w-100">
                                            @if ($data->status_spv == null)
                                            <a href="{{ url('admin/ketinggian/spv/setuju') }}/{{ $data->id }}"
                                                onclick="return confirm('Apakah Anda Yakin?')"
                                                class="btn btn-primary m-t-15 waves-effect">
                                                <i class="fa fa-check"></i>
                                            </a>
                                            <a href="{{ url('admin/ketinggian/spv/tolak') }}/{{ $data->id }}"
                                                onclick="return confirm('Apakah Anda Yakin?')"
                                                class="btn btn-danger m-t-15 waves-effect">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            @else
                                            {{ $data->status_spv }}
                                            @endif
                                        </div>
                                        @else
                                        {{ $data->status_spv }}
                                        @endif
                                    </td>
                                    

                                    <td class="font-weight-600">
                                        @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 1)
                                        <div class="btn-group d-flex align-items-center justify-content-between w-100">
                                            @if ($data->status_spv == 'SETUJU' && $data->status_hse == null)
                                                <a href="{{ url('admin/ketinggian/hse/setuju') }}/{{ $data->id }}"
                                                    onclick="return confirm('Apakah Anda Yakin?')"
                                                    class="btn btn-primary m-t-15 waves-effect">
                                                    <i class="fa fa-check"></i>
                                                </a>
                                                <a href="{{ url('admin/ketinggian/hse/tolak') }}/{{ $data->id }}"
                                                    onclick="return confirm('Apakah Anda Yakin?')"
                                                    class="btn btn-danger m-t-15 waves-effect">
                                                    <i class="fa fa-times"></i>
                                                </a>
                                                
                                            @else
                                            @if ($data->status_hse == 'SETUJU')
                                                {{ $data->status_hse }}
                                            @else
                                            <button class="btn btn-secondary m-t-15" disabled>
                                                <i class="fa fa-check"></i>
                                            </button>
                                            <button
                                                class="btn btn-secondary m-t-15" disabled>
                                                <i class="fa fa-times"></i>
                                            </button>
                                            @endif
                                           
                                            @endif
                                        </div>
                                        @else
                                        {{ $data->status_hse }}
                                        @endif
                                    </td>

                                    <td class="font-weight-600">
                                        @if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1)

                                        <div class="btn-group d-flex align-items-center justify-content-between w-100">
                                            @if ($data->status_manager == null && $data->status_hse == 'SETUJU')
                                            <a href="{{ url('admin/ketinggian/mng/setuju') }}/{{ $data->id }}"
                                                onclick="return confirm('Apakah Anda Yakin?')"
                                                class="btn btn-primary m-t-15 waves-effect">
                                                <i class="fa fa-check"></i>
                                            </a>
                                            <a href="{{ url('admin/ketinggian/mng/tolak') }}/{{ $data->id }}"
                                                onclick="return confirm('Apakah Anda Yakin?')"
                                                class="btn btn-danger m-t-15 waves-effect">
                                                <i class="fa fa-times"></i>
                                            </a>

                                            @else
                                            @if ($data->status_manager == 'SETUJU')
                                                {{ $data->status_manager }}
                                            @else
                                            <button
                                                class="btn btn-secondary m-t-15" disabled>
                                                <i class="fa fa-check"></i>
                                            </button>
                                            <button 
                                                class="btn btn-secondary m-t-15" disabled>
                                                <i class="fa fa-times"></i>
                                        </button>
                                            @endif
                                            
                                            @endif
                                        </div>
                                        @else
                                        {{ $data->status_manager }}
                                        @endif
                                    </td>

                                    @if (Auth::user()->role_id == 1)
                                    <th>
                                        <div class="btn-group d-flex align-items-center justify-content-between w-100">
                                            <a href="{{ url('admin/ketinggian/delete') }}/{{ $data->id }}"
                                                onclick="return confirm('Apakah Anda Yakin?')"
                                                class="btn btn-danger m-t-5 waves-effect">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </th>
                                    @endif
                                </tr>
                                @endforeach
                            </table>

                        </div>

                    </div>
                </div>
            </div>
            </div>
        </section>
    </div>
    <div class="modal fade mjawaban" id="mjawaban" tabindex="-1" role="dialog" aria-labelledby="formModal"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModal">JAWABAN</h5>

                    <button onclick="refreshPage()">X</button>
                </div>
                <div class="modal-body">


                    <table class="table table=striped">
                        <tr>
                            <th>
                                Pertanyaan
                            </th>

                            <th>
                                Jawaban
                            </th>

                        </tr>

                        <tr>
                            <td>
                                <label for="">1. Apakah bekerjs di ketinggian didekat diperlukan untuk
                                    menyelesaikan
                                    pekerjaan? </label>
                            </td>
                            <td>
                                <input id="pertanyaan_1" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">2. Apakah cuaca mendukung untuk menyelesaikan pekerjaan
                                    dimaksud? </label>
                            </td>
                            <td>
                                <input id="pertanyaan_2" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">3. Apakah pekerjaan tersebut telah dikomunikasikan dengan
                                    penanggung
                                    jawab/sponsor?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_3" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">4. Apakah JSA pekerjaan ini telah dibuat?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_4" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">5. Apakah personil yang bekerja atau mengoprasikan alat menerima
                                    instruksi, dan pelatihan yang cukup?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_5" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">6. Apakah personil yang bekerja di ketinggian sudah menggunakan
                                    helm
                                    dengan chan straps?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_6" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">7. Apakah sistem tali penyandang dua rangkap digunakan jika perlu
                                    melepas dan memasangkan di ketinggian?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_7" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">8. Apakah semua alat pelindung jatuh sudah diberi tag tanggal
                                    inspeksi?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_8" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">9. Apakah semua anchor point dari alat penahan jatuh tunggal
                                    mampu
                                    menahan beban 15 kn?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_9" type="text" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="">10. apakah semua platform kerja ketinggian, kotak lift, dan kotak
                                    kerja sudah sesuai dengan standard?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_10" type="text" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="">11. Apakah petugas yang akan mengoprasikan EWP sudah mempunyai
                                    sertifikasi?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_11" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">12. Sudahkah dibuat zona eksklusif dibawah area pekerjaan dengan
                                    memasang barikade atau jaring pengaman?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_12" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">13. Sdahkah dibuat zona eksklusif dibawah area pekerjaan dengan
                                    memasang barikade atau jaring pengaman?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_13" type="text" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="">14. Apakah sudah ada rencana respon darurat dan dikomunikasikan
                                    jika
                                    ada orang yang jatuh?</label>
                            </td>
                            <td>
                                <input id="pertanyaan_14" type="text" readonly>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection

@push('styles')
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script> --}}
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    
@endpush
@push('scripts')
<script>
    function refreshPage() {
        location.reload();
    }
</script>
    <script>
        $(".jawaban").on("click", function() {
            var a = $(this).data('id');
            $.ajax({
                url: "{{ url('admin/ketinggian/jawaban') }}/" + a,
                dataType: "json",
                success: function(data) {
                    jQuery.noConflict();
                    $("#mjawaban").modal('show');
                    $("#pertanyaan_1").val(data.pertanyaan_1);
                    $("#pertanyaan_2").val(data.pertanyaan_2);
                    $("#pertanyaan_3").val(data.pertanyaan_3);
                    $("#pertanyaan_4").val(data.pertanyaan_4);
                    $("#pertanyaan_5").val(data.pertanyaan_5);
                    $("#pertanyaan_6").val(data.pertanyaan_6);
                    $("#pertanyaan_7").val(data.pertanyaan_7);
                    $("#pertanyaan_8").val(data.pertanyaan_8);
                    $("#pertanyaan_9").val(data.pertanyaan_9);
                    $("#pertanyaan_10").val(data.pertanyaan_10);
                    $("#pertanyaan_11").val(data.pertanyaan_11);
                    $("#pertanyaan_12").val(data.pertanyaan_12);
                    $("#pertanyaan_13").val(data.pertanyaan_13);
                    $("#pertanyaan_14").val(data.pertanyaan_14);

                }
            });
            console.log();
            $('.select2').select2({
                theme: 'bootstrap4',
                placeholder: "-- Pilih --",
                allowClear: true
            });
            $('.select2').one('select2:open', function(e) {
                $('input.select2-search__field').prop('placeholder', 'ketik untuk mencari');
            });
        });
    </script>

    <script>
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.classList.add('alert', 'alert-' + type, 'alert-dismissible', 'fade', 'show');
            notification.innerHTML = message +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
            document.querySelector('#notifications').appendChild(notification);
            setTimeout(() => notification.remove(), 5000);
        }
    </script>
@endpush
