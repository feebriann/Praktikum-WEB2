<?php
$namaLengkap = "Muhammad Febrian";
$nim = 2410010172;
$program_studi = "Teknik Infomatika";
$ipk_target = 3.5;

echo "<h1>Selamat Datang Mahasiswa Yang terhormat</h1>";
echo "Nama : $namaLengkap<br>";
echo "NIM : $nim<br>";
echo "Program Studi : $program_studi<br>";
echo "Target IPK : $ipk_target<br>";

$total_semester = 8;
$semester_ini = 4;

$pengurangan = $total_semester - $semester_ini;
echo "Hasil Dari Sisa Semester yang akan dijalani : $pengurangan";
?>