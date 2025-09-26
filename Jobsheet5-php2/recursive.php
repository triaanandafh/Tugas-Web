<?php
// function tampilkanHaloDunia(){
//     echo "Halo dunia! <br>";

//     tampilkanHaloDunia();
// }

// tampilkanHaloDunia();

// using for loop
// for ($i=1; $i <= 25; $i++){
//     echo "Perulangan ke-{$i} <br>";
// }

// recursive function without forloop
function tampilkanAngka (int $jumlah, int $indeks = 1){
    echo "Perulangan ke-{$indeks} <br>";

    // panggil diri sendiri selama $indeks <=$jumlah
    if ($indeks < $jumlah){
        tampilkanAngka($jumlah, $indeks + 1);
    }
}
tampilkanAngka(20);
?>

