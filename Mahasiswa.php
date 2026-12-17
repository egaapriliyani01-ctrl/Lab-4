<?php

declare(strict_types=1);

require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Semester.php';

class Mahasiswa
{
    public const int BATAS_SKS = 24;
    private static int $jumlahObject = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil,
    ) {
        self::$jumlahObject++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahObject;
    }

    public function predikat(): Predikat
    {
        return Predikat::dariIpk($this->ipk);
    }

    public function info(): string
    {
        return sprintf(
            "NIM: %s | Nama: %s | Prodi: %s | IPK: %.2f | Predikat: %s | %s | Maks SKS: %d",
            $this->nim,
            $this->nama,
            $this->prodi,
            $this->ipk,
            $this->predikat()->label(),
            $this->semester->label(),
            self::BATAS_SKS
        );
    }
}
