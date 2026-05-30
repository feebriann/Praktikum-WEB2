<?php
// Data Mahasiswa dalam bentuk array Multidimensi (Array di dalam Array)
$siswa = [
    ["nama" => "pongkeng", "nilai" => 85],
    ["nama" => "Bubub", "nilai" => 60],
    ["nama" => "Cici", "nilai" => 95],
    ["nama" => "Dodo", "nilai" => 40]
];

echo "<h2>Daftar Kelulusan Mahasiswa</h2>";
echo "<table border='1' cellpadding='10' cellspasing='0'";
echo "<tr><th>Nama</th><th>Nilai</th><th>Keterangan</th></tr>";

foreach ($siswa as $s) {
    //logika Penentuan Lulus
    if ($s['nilai'] >= 70) {
        $keterangan = "LULUS";
        $warna = "green";
    } else {
        $keterangan = "GAGAL";
        $warna = "red";
    }

    echo "<tr>";
    echo "<td>" . $s['nama'] ."</td>";
    echo "<td>" . $s['nilai'] ."</td>";
    echo "<td style='color: $warna; font-weight: bold;'>$keterangan</td>";
    echo "</tr>";
}

echo "</table>";
?>