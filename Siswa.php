
<?php

class Siswa
{
    private string $nama;
    private float $nilai;

    public function __construct(string $nama, float $nilai)
    {
        $this->nama = $nama;
        $this->setNilai($nilai);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): float
    {
        return $this->nilai;
    }

    public function setNilai(float $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new InvalidArgumentException("Nilai harus berada antara 0 sampai 100.");
        }

        $this->nilai = $nilai;
    }

    public function predikat(): string
    {
        if ($this->nilai >= 85) {
            return "A";
        } elseif ($this->nilai >= 75) {
            return "B";
        } elseif ($this->nilai >= 65) {
            return "C";
        } elseif ($this->nilai >= 50) {
            return "D";
        } else {
            return "E";
        }
    }
}
