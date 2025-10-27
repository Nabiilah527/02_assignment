<?php
$jumlahUang = 1575250;

// Keterangan variabel:
// $a -> 100.000
// $b -> 50.000
// $c -> 20.000
// $d -> 5.000
// $e -> 100
// $f -> 50

// 1. Pecahan 100.000
$a = floor($jumlahUang / 100000);
$sisa = $jumlahUang % 100000; // Sisa uang setelah diambil 100rb

// 2. Pecahan 50.000 (dari $sisa)
$b = floor($sisa / 50000);
$sisa = $sisa % 50000; // Sisa uang setelah diambil 50rb

// 3. Pecahan 20.000 (dari $sisa)
$c = floor($sisa / 20000);
$sisa = $sisa % 20000; // Sisa uang setelah diambil 20rb

// 4. Pecahan 5.000 (dari $sisa)
$d = floor($sisa / 5000);
$sisa = $sisa % 5000; // Sisa uang setelah diambil 5rb

// 5. Pecahan 100 (dari $sisa)
$e = floor($sisa / 100);
$sisa = $sisa % 100; // Sisa uang setelah diambil 100

// 6. Pecahan 50 (dari $sisa)
$f = floor($sisa / 50);
// $sisa_akhir = $sisa % 50


echo "Jumlah Rp. 100.000 : ".$a."<br />"; // Output: 15
echo "Jumlah Rp. 50.000 : ".$b."<br />";  // Output: 1
echo "Jumlah Rp. 20.000 : ".$c."<br />";  // Output: 1
echo "Jumlah Rp. 5.000 : ".$d."<br />";   // Output: 1
echo "Jumlah Rp. 100 : ".$e."<br />";    // Output: 2
echo "Jumlah Rp. 50 : ".$f."<br />";      // Output: 1
?>