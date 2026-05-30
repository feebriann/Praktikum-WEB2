<?php
// Data Mahasiswa dalam bentuk array Multidimensi
$siswa = [
    ["nama" => "pongkeng", "nilai" => 85],
    ["nama" => "Bubub", "nilai" => 60],
    ["nama" => "Cici", "nilai" => 95],
    ["nama" => "Dodo", "nilai" => 40],
    ["nama" => "gibran",  "nilai" => 78], // Tambahan data untuk tes Grade B+
    ["nama" => "kucai", "nilai" => 68]  // Tambahan data untuk tes Grade C+
];

echo "<h2>Daftar Kelulusan & Grade Mahasiswa</h2>";
// Memperbaiki typo 'cellspasing' menjadi 'cellspacing' agar tabel lebih rapi
echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 50%; text-align: center;'>";
echo "<tr style='background-color: #f2f2f2;'>
        <th>Nama</th>
        <th>Nilai</th>
        <th>Grade</th>
        <th>Keterangan</th>
      </tr>";

foreach ($siswa as $s) {
    $nilai = $s['nilai'];

    // 1. Logika Penentuan Grade (if-elseif)
    if ($nilai > 80) {
        $grade = "A";
    } elseif ($nilai > 75) {
        $grade = "B+";
    } elseif ($nilai > 65) {
        $grade = "C+";
    } elseif ($nilai > 60) {
        $grade = "C";
    } else {
        $grade = "D";
    }

    // 2. Logika Penentuan Lulus
    if ($nilai >= 70) {
        $keterangan = "LULUS";
        $warna = "green";
    } else {
        $keterangan = "GAGAL";
        $warna = "red";
    }

    // Menampilkan baris tabel
    echo "<tr>";
    echo "<td>" . $s['nama'] . "</td>";
    echo "<td>" . $nilai . "</td>";
    echo "<td><strong>" . $grade . "</strong></td>";
    echo "<td style='color: $warna; font-weight: bold;'>$keterangan</td>";
    echo "</tr>";
}

echo "</table>";
?>