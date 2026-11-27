<?php

declare(strict_types=1);

require_once __DIR__ . '/Semester.php';
require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

/*
 * Bukti error jika properti readonly ($mhs->nim) diubah setelah inisialisasi:
 *
 * $mhsTest = new Mahasiswa('24.24.032569', 'Novy Astoty');
 * $mhsTest->nim = '24.24.999999';
 * // Error: Cannot modify readonly property Mahasiswa::$nim
 */

$mhs1 = new Mahasiswa('24.24.032569', 'Novy Astoty', 'Pendidikan Teknologi Informasi', 3.85);
$mhs2 = new Mahasiswa('24.24.032570', 'Rina Kartika', 'Pendidikan Teknologi Informasi', 3.25);

echo "Batas SKS Maksimal: " . Mahasiswa::BATAS_SKS . "\n";
echo $mhs1->info(Semester::Ganjil) . "\n";
echo $mhs2->info(Semester::Genap) . "\n";
echo "Total object Mahasiswa dibuat: " . Mahasiswa::getJumlah() . "\n\n";

$produk1 = new Produk('PRD-01', 'Buku PHP 8', 50000, 3);
$produk2 = new Produk('PRD-02', 'Keyboard Mechanical', 250000, 2);

echo $produk1->info() . "\n";
echo $produk2->info() . "\n";
echo "Total object Produk dibuat: " . Produk::getJumlah() . "\n";
