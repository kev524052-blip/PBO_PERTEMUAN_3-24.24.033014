
<?php

require_once 'Rekening.php';
require_once 'Siswa.php';

echo "====================================\n";
echo "       PROGRAM PBO PERTEMUAN 3\n";
echo "====================================\n\n";

$rekening1 = new Rekening(
    "1234567890",
    "Ahmad Maulandani Kevin",
    1000000
);

$rekening2 = new Rekening(
    "0987654321",
    "Andi Saputra",
    500000
);

echo "=== DATA REKENING ===\n";
echo "Nomor Rekening : " . $rekening1->getNomor() . "\n";
echo "Pemilik        : " . $rekening1->getPemilik() . "\n";
echo "Saldo Awal     : Rp " . number_format($rekening1->getSaldo(), 0, ',', '.') . "\n";

echo "\n=== TRANSAKSI SETOR ===\n";
if ($rekening1->setor(500000)) {
    echo "Setor Rp 500.000 berhasil.\n";
}

echo "\n=== TRANSAKSI TARIK ===\n";
if ($rekening1->tarik(200000)) {
    echo "Tarik Rp 200.000 berhasil.\n";
}

echo "\n=== TRANSAKSI TRANSFER ===\n";
if ($rekening1->transfer($rekening2, 300000)) {
    echo "Transfer Rp 300.000 berhasil.\n";
}

echo "\n=== SALDO AKHIR ===\n";
echo "Saldo Ahmad : Rp " . number_format($rekening1->getSaldo(), 0, ',', '.') . "\n";
echo "Saldo Andi  : Rp " . number_format($rekening2->getSaldo(), 0, ',', '.') . "\n";

echo "\n=== RIWAYAT TRANSAKSI ===\n";
foreach ($rekening1->getRiwayat() as $transaksi) {
    echo "- " . $transaksi . "\n";
}

echo "\n=== DATA SISWA ===\n";

$siswa = new Siswa("Ahmad Maulandani Kevin", 90);

echo "Nama     : " . $siswa->getNama() . "\n";
echo "Nilai    : " . $siswa->getNilai() . "\n";
echo "Predikat : " . $siswa->predikat() . "\n";

echo "\n=== PENGUJIAN VALIDASI ===\n";

try {
    $siswa->setNilai(120);
} catch (InvalidArgumentException $e) {
    echo "Validasi berhasil: " . $e->getMessage() . "\n";
}

?>
