<?php
$buah = array(
    "Apel" => 15000,
    "Mangga" => 20000,
    "Jeruk" => 18000,
    "Pisang" => 12000,
    "Anggur" => 30000
);

echo "<h3>Array Awal</h3>";
foreach($buah as $nama => $harga){
    echo "$nama = Rp.$harga <br>";
}

$temp = $buah;
sort($temp);

echo "<h3>sort()</h3>";
foreach($temp as $data){
    echo "Rp.$data <br>";
}

$temp = $buah;
rsort($temp);

echo "<h3>rsort()</h3>";
foreach($temp as $data){
    echo "Rp.$data <br>";
}

$temp = $buah;
asort($temp);

echo "<h3>asort()</h3>";
foreach($temp as $nama => $harga){
    echo "$nama = Rp.$harga <br>";
}

$temp = $buah;
arsort($temp);

echo "<h3>arsort()</h3>";
foreach($temp as $nama => $harga){
    echo "$nama = Rp.$harga <br>";
}

$temp = $buah;
ksort($temp);

echo "<h3>ksort()</h3>";
foreach($temp as $nama => $harga){
    echo "$nama = Rp.$harga <br>";
}

$temp = $buah;
krsort($temp);

echo "<h3>krsort()</h3>";
foreach($temp as $nama => $harga){
    echo "$nama = Rp.$harga <br>";
}

?>