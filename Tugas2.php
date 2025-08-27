<?php
// Membuat class Pinjaman untuk menghitung pinjaman, bunga, angsuran, denda, dan total pembayaran
class Pinjaman
{
    // Properti untuk menyimpan data pinjaman
    public $pinjaman_awal;       // Jumlah uang yang dipinjam
    public $bunga;               // Persentase bunga pinjaman (%)
    public $lama_angsuran;       // Lama cicilan / angsuran dalam bulan
    public $denda_per_hari;      // Persentase denda per hari keterlambatan (%)
    public $hari_terlambat;      // Jumlah hari keterlambatan pembayaran

    // Method untuk menghitung jumlah bunga
    public function hitungBunga()
    {
        // Bunga = pinjaman_awal x (bunga / 100)
        return $this->pinjaman_awal * ($this->bunga / 100);
    }

    // Method untuk menghitung total pinjaman termasuk bunga
    public function totalPinjaman()
    {
        // Total Pinjaman = pinjaman_awal + jumlah bunga
        return $this->pinjaman_awal + $this->hitungBunga();
    }

    // Method untuk menghitung angsuran per bulan
    public function angsuranPerBulan()
    {
        // Angsuran per bulan = total pinjaman / lama angsuran
        return $this->totalPinjaman() / $this->lama_angsuran;
    }

    // Method untuk menghitung total denda keterlambatan
    public function totalDenda()
    {
        // Denda total = angsuran per bulan x (denda_per_hari / 100) x hari keterlambatan
        return $this->angsuranPerBulan() * ($this->denda_per_hari / 100) * $this->hari_terlambat;
    }

    // Method untuk menghitung total pembayaran bulan ini termasuk denda
    public function totalPembayaran()
    {
        return $this->angsuranPerBulan() + $this->totalDenda();
    }

    // Method untuk menampilkan semua rincian pinjaman
    public function tampilkanRincian()
    {
        echo "Pinjaman Awal: Rp. " . number_format($this->pinjaman_awal, 0, ',', '.') . "<br>"; // Menampilkan pinjaman awal
        echo "Bunga: Rp. " . number_format($this->hitungBunga(), 0, ',', '.') . "<br>"; // Menampilkan jumlah bunga
        echo "Total Pinjaman: Rp. " . number_format($this->totalPinjaman(), 0, ',', '.') . "<br>"; // Total pinjaman + bunga
        echo "Lama Angsuran: $this->lama_angsuran bulan<br>"; // Lama angsuran dalam bulan
        echo "Angsuran per Bulan: Rp. " . number_format($this->angsuranPerBulan(), 0, ',', '.') . "<br>"; // Cicilan per bulan
        echo "Hari Terlambat: $this->hari_terlambat hari<br>"; // Menampilkan jumlah hari keterlambatan
        echo "Denda: Rp. " . number_format($this->totalDenda(), 0, ',', '.') . "<br>"; // Menampilkan denda keterlambatan
        echo "Total Pembayaran: Rp. " . number_format($this->totalPembayaran(), 0, ',', '.'); // Total pembayaran bulan ini
    }
}

// Membuat objek pinjaman baru
$pinjaman1 = new Pinjaman();

// Mengisi properti objek secara manual
$pinjaman1->pinjaman_awal = 1000000;   // Rp 1.000.000
$pinjaman1->bunga = 10;                // 10% bunga
$pinjaman1->lama_angsuran = 5;         // 5 bulan cicilan
$pinjaman1->denda_per_hari = 0.15;    // 0,15% denda per hari keterlambatan
$pinjaman1->hari_terlambat = 40;       // 40 hari keterlambatan

// Menampilkan semua rincian pinjaman
$pinjaman1->tampilkanRincian();
?>
