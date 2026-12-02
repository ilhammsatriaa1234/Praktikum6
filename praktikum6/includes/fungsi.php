
<?php

// Mengubah angka menjadi format Rupiah.
function formatRupiah(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Menghitung harga setelah diskon produk.
function hargaSetelahDiskon(int $harga, int $persenDiskon = 0): int
{
    $potongan = $harga * $persenDiskon / 100;
    return (int) round($harga - $potongan);
}

// Menentukan label stok produk.
function labelStok(int $stok): string
{
    return match (true) {
        $stok === 0 => "Habis",
        $stok < 5 => "Tersisa $stok",
        default => "Tersedia"
    };
}

// Menentukan warna berdasarkan stok produk.
function warnaStok(int $stok): string
{
    return match (true) {
        $stok === 0 => "bg-red-100 text-red-700",
        $stok < 5 => "bg-amber-100 text-amber-700",
        default => "bg-green-100 text-green-700"
    };
}

// Menghitung total nilai seluruh stok produk.
function hitungNilaiStok(array $daftarProduk): int
{
    $total = 0;

    foreach ($daftarProduk as $item) {
        $total += hargaSetelahDiskon($item["harga"], $item["diskon"]) * $item["stok"];
    }

    return $total;
}

// Menghitung jumlah produk yang mendapatkan diskon.
function hitungProdukDiskon(array $daftarProduk): int
{
    $jumlah = 0;

    foreach ($daftarProduk as $item) {
        if ($item["diskon"] > 0) {
            $jumlah++;
        }
    }

    return $jumlah;
}

// Menghitung diskon belanja.
// Setiap kelipatan Rp50.000 mendapatkan diskon 3%.
function diskonBelanja(int $totalBelanja): int
{
    $persen = intdiv($totalBelanja, 50000) * 3;

    return (int) round($totalBelanja * $persen / 100);
}

// Mencari produk dengan harga termurah.
function cariProdukTermurah(array $daftarProduk): array
{
    $termurah = [];

    foreach ($daftarProduk as $item) {
        if (!isset($termurah["harga"]) || $item["harga"] < $termurah["harga"]) {
            $termurah = $item;
        }
    }

    return $termurah;
}

// Mengamankan teks sebelum ditampilkan ke halaman HTML.
function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// Mengalihkan pengguna ke halaman lain.
function pindahKe(string $halaman): void
{
    header('Location: ' . $halaman);
    exit;
}

// Menyimpan pesan sementara di session untuk ditampilkan setelah redirect.
function aturFlash(string $pesan, string $jenis = 'berhasil'): void
{
    $_SESSION['flash'] = [
        'pesan' => $pesan,
        'jenis' => $jenis
    ];
}

// Membatasi halaman tertentu agar hanya dapat dibuka setelah login.
function wajibLogin(): void
{
    if (!isset($_SESSION['pengguna'])) {
        aturFlash('Silakan login terlebih dahulu untuk membuka halaman tersebut.', 'gagal');
        pindahKe('login.php');
    }
}