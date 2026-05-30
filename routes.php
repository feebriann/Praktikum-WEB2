<?php
if (isset($_GET["page"])) {
    $page = $_GET["page"];
} else {
    $page = "";
}

switch ($page) {
    case "":
    case "dashboard":
        include "pages/dashboard.php";
        break;
    case "barang":
        include "pages/barang/index.php";
        break;
    case "barangtambah":
        include "pages/barang/tambah.php";
        break;
    case "barangtambahproses":
        include "pages/barang/proses_tambah.php";
        break;
    case "barangedit":
        include "pages/barang/edit.php";
        break;
    case "barangeditproses":
        include "pages/barang/proses_edit.php";
        break;
    case "baranghapusproses":
        include "pages/barang/proses_hapus.php";
        break;
    case "404":
        include "pages/404.php";
        break;
    default:
        include "pages/404.php"; // Jika page tidak terdaftar, lari ke halaman 404
        break;
}