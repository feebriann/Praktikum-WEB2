<?php
// 1. Load library dan koneksi
require '../../vendor/autoload.php'; 
require '../../koneksi.php';

use Spipu\Html2Pdf\Html2Pdf;

// 2. Ambil data dari database (Ditambah fitur Filter Kategori)
if (isset($_GET['id_kategori']) && $_GET['id_kategori'] != '') {
    $id_kategori = $_GET['id_kategori'];
    $stmt = $pdo->prepare("SELECT barang.*, kategori.nama_kategori 
                           FROM barang JOIN kategori ON barang.kategori_id = kategori.id 
                           WHERE barang.kategori_id = :id_kategori");
    $stmt->execute(['id_kategori' => $id_kategori]);
} else {
    // Tampilkan semua jika tidak ada filter
    $stmt = $pdo->query("SELECT barang.*, kategori.nama_kategori 
                         FROM barang JOIN kategori ON barang.kategori_id = kategori.id");
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Mulai menangkap output HTML
ob_start();
?>

<page backtop="35mm" backbottom="20mm">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            font-size: 12px;
        }
        
        /* Area Header */
        .page-header {
            text-align: center;
            padding-top: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #2c3e50;
        }
        .logo {
            height: 60px;
        }

        /* Area Footer */
        .page-footer {
            text-align: right;
            padding-top: 10px;
            padding-right: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #7f8c8d;
        }

        /* Tabel UI */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #34495e;
            color: #ffffff;
            font-weight: bold;
            padding: 10px 5px;
            text-align: center;
            border: 1px solid #34495e;
        }
        td {
            border: 1px solid #bdc3c7;
            padding: 8px 5px;
            vertical-align: middle;
        }
        
        /* Efek Belang-belang untuk Baris (Zebra Striping) */
        tr.even td { background-color: #f9f9f9; }
        tr.odd td { background-color: #ffffff; }

        /* Utilitas Teks */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>

    <page_header>
        <div class="page-header">
            <img src="../../image/Logo Uniska.png" alt="Logo Instansi" class="logo">
        </div>
    </page_header>

    <page_footer>
        <div class="page-footer">
            Dicetak pada: <?= date('d M Y'); ?> | Halaman [[page_cu]] dari [[page_nb]]
        </div>
    </page_footer>

    <h3 style="text-align: center; color: #2c3e50; margin-top: 20px; margin-bottom: 5px;">LAPORAN INVENTARIS BARANG</h3>
    <p style="text-align: center; font-size: 12px; color: #7f8c8d; margin-bottom: 25px;">Periode Cetak: <?= date('d-m-Y'); ?></p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Nama Barang</th>
                <th style="width: 25%;">Kategori</th>
                <th style="width: 20%;">Harga</th>
                <th style="width: 15%;">Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($data as $index => $row): 
                $rowClass = ($index % 2 == 0) ? 'even' : 'odd';
            ?>
                <tr class="<?= $rowClass ?>">
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                    <td class="text-center"><?= htmlspecialchars($row['nama_kategori']); ?></td>
                    <td class="text-right">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?= $row['stok']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</page>

<?php
// 4. Simpan isi buffer ke variabel HTML
$html = ob_get_clean();

// 5. Konversi HTML tersebut menjadi File PDF
try {
    $html2pdf = new Html2Pdf('P', 'A4', 'en');
    $html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->writeHTML($html);
    $html2pdf->output('Laporan_Barang.pdf');
} catch (Exception $e) {
    echo $e->getMessage();
}
?>