<?php

declare(strict_types=1);

class Produk
{
    public const string MATA_UANG = 'IDR';
    private static int $jumlahProduk = 0;

    public function __construct(
        public readonly string $kode,
        public string $nama,
        public int $harga,
        public int $stok,
    ) {
        self::$jumlahProduk++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahProduk;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return sprintf(
            "[%s] %s | %s %s (Stok: %d, Total: %s)",
            $this->kode,
            $this->nama,
            self::MATA_UANG,
            number_format($this->harga, 0, ',', '.'),
            $this->stok,
            number_format($this->totalNilai(), 0, ',', '.')
        );
    }
}
