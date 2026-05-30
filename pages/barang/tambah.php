<?php
require 'koneksi.php'; 
$stmt_kategori = $pdo->query("SELECT id, nama_kategori FROM kategori");
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Form Tambah Barang</h4>
            </div>
            <div class="card-body">
                <form action="?page=barangtambahproses" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <?php while ($kat = $stmt_kategori->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?= $kat['id']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                            <a href="?page=barang" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>