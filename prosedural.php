<?php

// Data tiga buku menggunakan array
$buku = [
    [
        "judul" => "Laskar Pelangi",
        "penulis" => "Andrea Hirata",
        "tahun" => 2005
    ],
    [
        "judul" => "Bumi",
        "penulis" => "Tere Liye",
        "tahun" => 2014
    ],
    [
        "judul" => "Negeri 5 Menara",
        "penulis" => "Ahmad Fuadi",
        "tahun" => 2009
    ]
];

// Fungsi untuk menampilkan data buku
function tampilkanBuku(array $daftarBuku): void
{
    echo "===== DAFTAR BUKU =====\n";

    foreach ($daftarBuku as $nomor => $item) {
        echo "Buku ke-" . ($nomor + 1) . "\n";
        echo "Judul   : " . $item["judul"] . "\n";
        echo "Penulis : " . $item["penulis"] . "\n";
        echo "Tahun   : " . $item["tahun"] . "\n";
        echo "------------------------\n";
    }
}

// Memanggil fungsi
tampilkanBuku($buku);

?>
