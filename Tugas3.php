<?php
// 1. Inisialisasi Array Dasar (Buah-buahan)
$buah = ["Apel", "Pisang", "Jeruk"];

echo "### Array Awal ###\n";
print_r($buah);

// 2. Penambahan Data (Push)
// Menambahkan "Mangga" ke akhir array
array_push($buah, "Mangga");
// Atau menggunakan shorthand []
$buah[] = "Semangka";

echo "\n### Setelah Penambahan (Mangga & Semangka) ###\n";
print_r($buah);

// 3. Penghapusan Data
// Menghapus elemen terakhir (Semangka)
array_pop($buah); 
// Menghapus elemen berdasarkan indeks (misal: Pisang di indeks 1)
unset($buah[1]); 

echo "\n### Setelah Penghapusan (Hapus Terakhir & Indeks 1) ###\n";
// Re-index array agar urut kembali menggunakan array_values
$buah = array_values($buah);
print_r($buah);

// 4. Penghitungan Panjang Array
$jumlahBuah = count($buah);
echo "\nJumlah elemen dalam array: " . $jumlahBuah . "\n";

// 5. Operasi sub_str (Manipulasi String dalam Array)
// Kita akan mengambil 3 huruf pertama dari setiap buah
echo "\n### Operasi substr (3 Huruf Pertama Setiap Buah) ###\n";
foreach ($buah as $item) {
    echo "Asli: $item -> Potong: " . substr($item, 0, 3) . "\n";
}

// 6. Operasi Lain-lain yang Berguna

// a. Mengecek apakah data ada di array (in_array)
if (in_array("Apel", $buah)) {
    echo "\nApel ditemukan!";
}

// b. Menggabungkan Array (array_merge)
$tambahan = ["Melon", "Anggur"];
$semuaBuah = array_merge($buah, $tambahan);

echo "\n\n### Hasil Gabungan Array ###\n";
print_r($semuaBuah);

// c. Mengubah Array menjadi String (implode)
echo "\nDaftar buah (String): " . implode(", ", $semuaBuah) . "\n";
?>
