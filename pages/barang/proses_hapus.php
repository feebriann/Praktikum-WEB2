<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['_method'] === 'DELETE') {
    $id = $_POST['id'];

    $sql = "DELETE FROM barang WHERE id = ?";
    $pdo->prepare($sql)->execute([$id]);

    echo '<meta http-equiv="refresh" content="0;url=?page=barang&pesan=dihapus" />';
    exit();
}
?>