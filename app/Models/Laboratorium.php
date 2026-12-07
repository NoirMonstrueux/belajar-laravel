<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber ruang laboratorium disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode_lab'         => 'LAB01',
            'nama_lab'         => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 PC Core i5 (RAM 16GB), Proyektor, AC, Papan Tulis Kaca, Laragon & VS Code.'
        ],
        [
            'kode_lab'         => 'LAB02',
            'nama_lab'         => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, M.T.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => '35 PC Core i5, Router Mikrotik, Switch Cisco, Crimping Tools, Cisco Packet Tracer.'
        ],
        [
            'kode_lab'         => 'LAB03',
            'nama_lab'         => 'Lab Basis Data & Sistem Informasi',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '40 PC Core i7 (RAM 16GB), Server Lokal MySQL & PostgreSQL, Smart TV.'
        ],
        [
            'kode_lab'         => 'LAB04',
            'nama_lab'         => 'Lab Multimedia & Desain Grafis',
            'penanggung_jawab' => 'Andi Pratama, S.Kom., M.Ds.',
            'kapasitas_pc'     => 30,
            'status'           => 'Tersedia',
            'fasilitas'        => '30 PC Workstation Core i7, GPU RTX 3060, Monitor IPS, Pen Tablet.'
        ],
        [
            'kode_lab'         => 'LAB05',
            'nama_lab'         => 'Lab Kecerdasan Buatan & IoT',
            'penanggung_jawab' => 'Dr. Hendra Kusuma, M.Kom.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '25 PC GPU Workstation, Kit Mikrokontroler ESP32, Modul Sensor IoT, Python Anaconda.'
        ]
    ];

    // Method 1: Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu laboratorium berdasarkan kode_lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Memfilter daftar laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            // Menggunakan stripos agar cocok untuk 'Tersedia' maupun 'Maintenance' / 'Sedang Maintenance'
            if (stripos($lab['status'], $status) !== false) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
