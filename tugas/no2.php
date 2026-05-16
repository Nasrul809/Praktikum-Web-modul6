<?php
$buah = array(
    "Apel"   => 15000,
    "Mangga" => 20000,
    "Jeruk"  => 18000,
    "Pisang" => 12000,
    "Anggur" => 30000
);

echo "Data awal array asosiatif :<br/>";
foreach ($buah as $nama => $harga) {
    echo "$nama : Rp.$harga<br/>";
}

echo "<br/>Mengambil semua nama buah menggunakan fungsi array_keys() :<br/>";
$daftar_buah = array_keys($buah);

foreach ($daftar_buah as $data => $nama) {
    echo "data ke-$data : $nama<br/>";
}

echo "<br/>Mengambil semua harga buah menggunakan fungsi array_values() :<br/>";
$daftar_harga = array_values($buah);

foreach ($daftar_harga as $data => $harga) {
    echo "data ke-$data : Rp.$harga<br/>";
}

echo "<br/>Mencari buah dengan harga 18000 menggunakan fungsi array_search() :<br/>";
$cari = array_search(18000, $buah);

echo "Harga Rp.18000 adalah milik buah : $cari<br/>";

echo "<br/>Membalik urutan array menggunakan fungsi array_reverse() :<br/>";
$terbalik = array_reverse($buah, true);

foreach ($terbalik as $nama => $harga) {
    echo "$nama : Rp.$harga<br/>";
}

echo "<br/>Menyaring buah dengan harga >= 18000 menggunakan fungsi array_filter() :<br/>";
$mahal = array_filter($buah, function($harga) {
    return $harga >= 18000;
});

foreach ($mahal as $nama => $harga) {
    echo "$nama : Rp.$harga<br/>";
}
?>