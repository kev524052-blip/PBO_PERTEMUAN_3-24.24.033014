
<?php

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik, float $saldo)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = $saldo;
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: Rp " . $jumlah;

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: Rp " . $jumlah;

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($tujuan === $this || $jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer ke " . $tujuan->getPemilik() . ": Rp " . $jumlah;
        $tujuan->riwayat[] = "Transfer dari " . $this->pemilik . ": Rp " . $jumlah;

        return true;
    }
}
