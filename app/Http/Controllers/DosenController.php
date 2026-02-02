<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
{
    // Kita buat data simulasi dalam bentuk array
    $dataDosen = [
        ['nama' => 'Budi Santoso', 'nip' => '19850101', 'matkul' => 'Akuntansi Sektor Publik', 'status' => 'Aktif'],
        ['nama' => 'Siti Aminah', 'nip' => '19900202', 'matkul' => 'Manajemen Biaya', 'status' => 'Aktif'],
        ['nama' => 'Andi Wijaya', 'nip' => '19880303', 'matkul' => 'Sistem Informasi Akuntansi', 'status' => 'Tidak Aktif'],
        ['nama' => 'Rina Permata', 'nip' => '19920404', 'matkul' => 'Audit Keuangan', 'status' => 'Aktif'],
        ['nama' => 'Fajar Ramadhan', 'nip' => '19870505', 'matkul' => 'Perpajakan', 'status' => 'Aktif'],
        ['nama' => 'Dewi Lestari', 'nip' => '19950606', 'matkul' => 'Analisis Laporan Keuangan', 'status' => 'Tidak Aktif'],
        ['nama' => 'Eko Prasetyo', 'nip' => '19830707', 'matkul' => 'Akuntansi Manajemen', 'status' => 'Aktif'],
        ['nama' => 'Maya Indah', 'nip' => '19910808', 'matkul' => 'Pengantar Bisnis', 'status' => 'Aktif'],
        ['nama' => 'Hendra Kusuma', 'nip' => '19890909', 'matkul' => 'Ekonomi Makro', 'status' => 'Tidak Aktif'],
        ['nama' => 'Sari Wijayanti', 'nip' => '19941010', 'matkul' => 'Etika Bisnis', 'status' => 'Aktif'],
    ];
        

    // Mengirim data ke file view bernama 'dosen'
    return view('dosen', ['dosen' => $dataDosen]);
}
}