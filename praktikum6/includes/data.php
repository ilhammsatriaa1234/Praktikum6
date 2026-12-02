<?php
$namaToko = "Kedai Cemal Cemil";

// Data akun latihan.
// Password disimpan dalam bentuk hash, bukan teks biasa.
$pengguna = [
    "admin" => [
        "nama" => "Admin",
        "password" => '$2y$10$Y5uCL7UREyIEANqnl8z94.P6ZA5RZfEp7vJg1GBVY24mjqnS/6Dz2'
    ],
    "Ilham" => [
        "nama" => "Ilham",
        "password" => '$2y$10$Ri0MvQB0dhSqJX8mfQtmr.zobA705K2bDGXATwr//Y95PZ269Q/Ue'
    ]
];

$produk = [
    "M001" => [
        "nama" => "Americano",
        "kategori" => "Kopi",
        "harga" => 18000,
        "diskon" => 0,
        "stok" => 10,
        "ikon" => "☕"
    ],
    "M002" => [
        "nama" => "Cafe Latte",
        "kategori" => "Kopi",
        "harga" => 22000,
        "diskon" => 10,
        "stok" => 8,
        "ikon" => "🥛"
    ],
    "M003" => [
        "nama" => "Cappuccino",
        "kategori" => "Kopi",
        "harga" => 23000,
        "diskon" => 5,
        "stok" => 6,
        "ikon" => "☕"
    ],
    "M004" => [
        "nama" => "Matcha Latte",
        "kategori" => "Non-Kopi",
        "harga" => 24000,
        "diskon" => 0,
        "stok" => 5,
        "ikon" => "🍵"
    ],
    "M005" => [
        "nama" => "Chocolate Latte",
        "kategori" => "Non-Kopi",
        "harga" => 23000,
        "diskon" => 15,
        "stok" => 7,
        "ikon" => "🍫"
    ],
    "M006" => [
        "nama" => "Croissant",
        "kategori" => "Camilan",
        "harga" => 15000,
        "diskon" => 0,
        "stok" => 12,
        "ikon" => "🥐"
    ],
    "M007" => [
        "nama" => "Cheesecake",
        "kategori" => "Camilan",
        "harga" => 25000,
        "diskon" => 10,
        "stok" => 4,
        "ikon" => "🍰"
    ],
    "M008" => [
        "nama" => "French Fries",
        "kategori" => "Camilan",
        "harga" => 18000,
        "diskon" => 0,
        "stok" => 9,
        "ikon" => "🍟"
    ],
    "M009" => [
        "nama" => "Es Kopi Gula Aren",
        "kategori" => "Kopi",
        "harga" => 20000,
        "diskon" => 20,
        "stok" => 0,
        "ikon" => "🧋"
    ]
];
