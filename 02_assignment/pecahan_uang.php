<?php
// Soal 2: Menentukan Jumlah Pecahan Uang
// Jumlah uang yang diambil: Rp 1.575.250,-
// Pecahan: 100000, 50000, 20000, 5000, 1000, 50

$jumlahUang = 1575250;

// Variabel untuk menyimpan jumlah masing-masing pecahan
$s1 = $s2 = $s3 = $s4 = $s5 = $s6 = 0;
$sisa = $jumlahUang; // Variabel sisa akan terus dikurangi

// 1. Pecahan Rp 100.000
$s1 = floor($sisa / 100000);
$sisa = $sisa % 100000;

// 2. Pecahan Rp 50.000
$s2 = floor($sisa / 50000);
$sisa = $sisa % 50000;

// 3. Pecahan Rp 20.000
$s3 = floor($sisa / 20000);
$sisa = $sisa % 20000;

// 4. Pecahan Rp 5.000
$s4 = floor($sisa / 5000);
$sisa = $sisa % 5000;

// 5. Pecahan Rp 1.000
$s5 = floor($sisa / 1000);
$sisa = $sisa % 1000;

// 6. Pecahan Rp 50
$s6 = floor($sisa / 50);
$sisa = $sisa % 50;

// Tampilkan hasil
echo "<h2>2. Menentukan Jumlah Pecahan Uang</h2>";
echo "Jumlah uang yang diambil: Rp. " . number_format($jumlahUang, 0, ',', '.') . "<br><br>";

echo "Jumlah pecahan Rp 100.000,- : " . $s1 . " lembar<br>";
echo "Jumlah pecahan Rp 50.000,-  : " . $s2 . " lembar<br>";
echo "Jumlah pecahan Rp 20.000,-  : " . $s3 . " lembar<br>";
echo "Jumlah pecahan Rp 5.000,-   : " . $s4 . " lembar<br>";
echo "Jumlah pecahan Rp 1.000,-   : " . $s5 . " lembar<br>";
echo "Jumlah pecahan Rp 50,-      : " . $s6 . " keping<br><br>";

echo "Sisa uang yang tidak tercover pecahan (Rp. 50-an): Rp. " . $sisa . "<br>";
?>
