@extends('layouts/index')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="row">
            <div class="col-12 col-sm-12 col-lg-12">
                <div id="flash-data" data-flashdata="{{ Session::get('success') }}"></div>
                <div class="card">
                    <div class="card-header">
                        <h4>Riwayat Permohonan Izin Ditolak</h4>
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
                                {{-- @if (Auth::user()->role_id == 4 || Auth::user()->role_id == 1) --}}
                                <th class="text-center">VerifSpv</th>
                                {{-- @endif --}}
                                {{-- @if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1) --}}
                                <th class="text-center">VerifMng</th>
                                {{-- @endif --}}
                                {{-- @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 1) --}}
                                <th class="text-center">VerifShe</th>
                                {{-- @endif --}}
                                {{-- @if (Auth::user()->role_id == 1) --}}
                                <th class="text-center">Opsi</th>
                                {{-- @endif --}}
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
                                            <a class="btn btn-link jawaban" data-id="{{ $data->id }}">
                                                AKTIF
                                            </a>
                                        @else
                                            <a class="btn btn-link jawaban" data-id="{{ $data->id }}">
                                                TIDAK AKTIF
                                            </a>
                                        @endif

                                    </td>
                                    <td class="font-weight-600 text-center">
                                        <div>
                                            <button class="btn btn-link chevron collapsed" type="button"
                                                data-toggle="collapse" data-target="#team-members-{{ $data->id }}"
                                                aria-expanded="false" aria-controls="team-members-{{ $data->id }}"
                                                onclick="rotateChevron(this)">
                                                <span>Lihat</span>
                                                <i class="fa fa-chevron-down chevron"></i>
                                            </button>
                                            <div class="collapse" id="team-members-{{ $data->id }}">
                                                <div>
                                                    <ul class="list-unstyled mb-0">
                                                        <?php foreach ($data_tim->where('ketinggian_id', $data->id) as $tim) { ?>
                                                        <li class="mb-2 d-flex flex-wrap align-items-start">
                                                            <span><?= $tim->karyawan->nama ?></span>
                                                        </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-600">
                                        @if (Auth::user()->role_id == 4 || Auth::user()->role_id == 1)
                                            <div
                                                class="btn-group d-flex align-items-center justify-content-between w-100">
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
                                        @if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1)

                                            <div
                                                class="btn-group d-flex align-items-center justify-content-between w-100">
                                                @if ($data->status_manager == null)
                                                    <span href="{{ url('admin/ketinggian/mng/setuju') }}/{{ $data->id }}"
                                                        onclick="return confirm('Apakah Anda Yakin?')"
                                                        class="btn btn-primary m-t-15 waves-effect">
                                                        <i class="fa fa-check"></i>
                                                    </span>
                                                    <a href="{{ url('admin/ketinggian/mng/tolak') }}/{{ $data->id }}"
                                                        onclick="return confirm('Apakah Anda Yakin?')"
                                                        class="btn btn-danger m-t-15 waves-effect">
                                                        <i class="fa fa-times"></i>
                                                    </a>
                                                @else
                                                    {{ $data->status_manager }}
                                                @endif
                                            </div>
                                        @else
                                            {{ $data->status_manager }}
                                        @endif
                            </td>

                            <td class="font-weight-600">
                                @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 1)
                                    <div class="btn-group d-flex align-items-center justify-content-between w-100">
                                        @if ($data->status_hse == null)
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
                                            {{ $data->status_hse }}
                                        @endif
                                    </div>
                                @else
                                    {{ $data->status_hse }}
                                @endif
                            </td>

                            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 4 || Auth::user()->role_id == 5)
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

@endsection
