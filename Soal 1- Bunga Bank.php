<?php
$saldoAwal = 1000000;
$bunga = 0.0025;
$bulan = 11;

$totalBunga = ($saldoAwal * $bunga) * $bulan;
$saldoAkhir = $saldoAwal + $totalBunga;

echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhir.",-";
?>