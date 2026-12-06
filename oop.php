<?php

// Membuat class Buku
class Buku
{
    // Constructor dan property
    public function __construct(
        private string $judul,
        private string $penulis,
        private int $tahun
    ) {
    }

    // Method untuk menampilkan data buku
    public function tampilkanBuku(): void
    {
        echo "Judul   : " . $this->judul . "\n";
        echo "Penulis : " . $this->penulis . "\n";
        echo "Tahun   : " . $this->tahun . "\n";
    }
}

// Membuat tiga object dari class Buku
$buku1 = new Buku("Laskar Pelangi", "Andrea Hirata", 2005);
$buku2 = new Buku("Bumi", "Tere Liye", 2014);
$buku3 = new Buku("Negeri 5 Menara", "Ahmad Fuadi", 2009);

// Menampilkan data buku
echo "===== DAFTAR BUKU OOP =====\n";

$buku1->tampilkanBuku();
echo "------------------------\n";

$buku2->tampilkanBuku();
echo "------------------------\n";

$buku3->tampilkanBuku();
echo "------------------------\n";

?>
