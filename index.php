<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$m1 = new Mahasiswa('24.24.032958', 'Ega Apriliani', 'Pendidikan Teknologi Informasi', 3.80, Semester::Ganjil);
$m2 = new Mahasiswa('24.24.032255', 'Rahmansyah', 'Pendidikan Teknologi Informasi', 3.25, Semester::Genap);

echo $m1->info() . "\n";
echo $m2->info() . "\n";
echo "Total object Mahasiswa: " . Mahasiswa::getJumlah() . "\n";

$semesterDariValue = Semester::from('ganjil');
echo "Semester::from('ganjil'): " . $semesterDariValue->label() . "\n";

$p1 = new Produk('PRD-01', 'Buku PBO PHP 8', 120000, 5);
echo $p1->info() . " | Total object Produk: " . Produk::getJumlah() . "\n";

/*
 * Bukti error saat mengubah properti readonly ($m1->nim):
 * $m1->nim = '99.99.999999';
 * -> Fatal error: Uncaught Error: Cannot modify readonly property Mahasiswa::$nim
 */
