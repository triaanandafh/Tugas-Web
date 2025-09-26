<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;

echo "Hasil Tambah: $hasilTambah <br>";
echo "Hasil Kurang: $hasilKurang <br>";
echo "Hasil Kali: $hasilKali <br>";
echo "Hasil Bagi: $hasilBagi <br>";
echo "Sisa Bagi: $sisaBagi <br>";
echo "Pangkat: $pangkat <br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "Hasil Sama: $hasilSama <br>";
echo "Hasil Tidak Sama: $hasilTidakSama <br>";
echo "Hasil Lebih Kecil: $hasilLebihKecil <br>";
echo "Hasil Lebih Kecil Sama: $hasilLebihKecilSama <br>";
echo "Hasil Lebih Besar Sama: $hasilLebihBesarSama <br>";

$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;


echo "Result AND: " . intval($hasilAnd) . "<br>";
echo "Result OR: " . intval($hasilOr) . "<br>";
echo "Result NOT A: " . intval($hasilNotA) . "<br>";
echo "Result NOT B: " . intval($hasilNotB) . "<br>";

$a += $b;
$a -= $b;
$a *= $b;
$a /= $b;
$a %= $b;

$a += $b;  
echo "After a += b, a = $a <br>";
$a -= $b;  
echo "After a -= b, a = $a <br>";
$a *= $b;  
echo "After a *= b, a = $a <br>";
$a /= $b;  
echo "After a /= b, a = $a <br>";



$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "Is a identical to b? " . ($hasilIdentik ? "true" : "false") . "<br>";
echo "Is a not identical to b? " . ($hasilTidakIdentik ? "true" : "false") . "<br>";

?>