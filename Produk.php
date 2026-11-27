<?php

declare(strict_types=1);

class Produk
{
    public const PPN_PERSEN = 11;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $kode,
        public string $nama,
        public int $harga,
        public int $stok,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "[{$this->kode}] {$this->nama} | Harga: {$this->harga} | Stok: {$this->stok} | Total Nilai: {$this->totalNilai()}";
    }
}
