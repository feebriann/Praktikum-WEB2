<?php
require 'koneksi.php';

$stmt = $pdo->query("SELECT barang.*, kategori.nama_kategori
                     FROM barang
                     JOIN kategori ON barang.kategori_id = kategori.id");
?>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Data telah <strong><?= htmlspecialchars($_GET['pesan']); ?></strong>!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="container mt-5 bg-white p-4 rounded border shadow-sm">
    <h2 class="mb-4">Data Barang Toko</h2>
    
    <div class="mb-3">
        <a href="?page=barangtambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>
        <a href="pages/barang/cetak.php" target="_blank" class="btn btn-success">
            <i class="bi bi-printer"></i> Cetak PDF
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no =1;
                while ($row = $stmt->fetch()):
                    if ($row['stok'] < 6) {
                        $status = "Hampir Habis";
                        $class = "text-danger fw-bold";
                    } else {
                        $status = "Tersedia";
                        $class = "text-success";
                    }
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td>RP <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td class="<?= $class; ?>"><?= $status; ?></td>
                        <td>
                            <a href="?page=barangedit&id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-pencil-alt"></i> Edit
                            </a>

                            <form action="?page=baranghapusproses" method="POST" style="display:inline;"
                             onsubmit="return confirm('Yakin hapus data?')">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>    
            </tbody>
        </table>
    </div>
</div>