<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KetinggianController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\ProgresController;
use App\Models\Pekerjaan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'showFormLogin'])->name('login');
Route::get('login', [AuthController::class, 'showFormLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => 'auth'], function () {

    // Admin
    Route::get('admin/dashboard',[DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/send-email', [DashboardController::class, 'sendEmail'])->name('send-email');
    Route::get('admin/dashboard/kirim{id}',[DashboardController::class, 'kirim']);


    Route::get('admin/pekerjaan',[PekerjaanController::class, 'index'])->name('pekerjaan.index');
    Route::post('admin/pekerjaaan/store',[PekerjaanController::class, 'store'])->name('pekerjaan.insert');
    Route::get('admin/pekerjaan/isiform/{id}', [PekerjaanController::class, 'isiform'])->name('pekerjaan.isiform');


    Route::get('admin/barang',[BarangController::class, 'index'])->name('barang.index');
    Route::post('admin/barang/store',[BarangController::class, 'store'])->name('barang.insert');
    
    
    Route::get('admin/ketinggian',[KetinggianController::class, 'index'])->name('ketinggian.index');
    Route::get('admin/ketinggian/spv/setuju/{id}',[KetinggianController::class, 'vspvs']);
    Route::get('admin/ketinggian/mng/setuju/{id}',[KetinggianController::class, 'vmngs']);
    Route::get('admin/ketinggian/hse/setuju/{id}',[KetinggianController::class, 'vhses']);
    Route::get('admin/ketinggian/spv/tolak/{id}',[KetinggianController::class, 'vspvt']);
    Route::get('admin/ketinggian/mng/tolak/{id}',[KetinggianController::class, 'vmngt']);
    Route::get('admin/ketinggian/hse/tolak/{id}',[KetinggianController::class, 'vhset']);
    Route::get('admin/ketinggian/delete/{id}', [KetinggianController::class, 'delete'])->name('ketinggian.delete')->middleware('auth');
    Route::post('admin/ketinggian/store',[KetinggianController::class, 'store'])->name('ketinggian.insert');


    Route::get('admin/permohonan/disetujui',[KetinggianController::class, 'disetujui'])->name('permohonan.disetujui');
    Route::get('admin/permohonan/ditolak',[KetinggianController::class, 'ditolak'])->name('permohonan.ditolak');

    Route::get('admin/permohonan/progres',[KetinggianController::class, 'progres'])->name('permohonan.progres');
    Route::get('admin/permohonan/lapprogres/{id}',[KetinggianController::class, 'lapprogres'])->name('permohonan.lapprogres');
    Route::post('admin/ketinggian/progres',[ProgresController::class, 'store'])->name('ketinggian.progres');

    Route::get('admin/karyawan',[KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('admin/karyawan/edit/{id}', [KaryawanController::class, 'karyawanedit'])->name('karyawan.edit');
    Route::post('admin/karyawan/update',[KaryawanController::class, 'karyawanupdate'])->name('karyawan.update')->middleware('auth');
    Route::post('admin/karyawan/save', [KaryawanController::class, 'karyawansave'])->name('karyawan.save')->middleware('auth');
    Route::get('admin/ketinggian/jawaban/{id}',[KetinggianController::class, 'jawabanid']);

    // Karyawan
    Route::get('karyawan/dashboard',[DashboardController::class, 'show'])->name('karyawan.dashboard');
    Route::get('karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
});

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
