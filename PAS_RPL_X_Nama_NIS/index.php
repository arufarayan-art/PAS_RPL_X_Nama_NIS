<?php
require 'koneksi.php';

$sql = "SELECT k.kode, k.judul_kitab, k.harga, b.nama_bidang
        FROM kitab AS k
        INNER JOIN bidang AS b ON k.id_bidang = b.id_bidang
        ORDER BY b.nama_bidang ASC, k.judul_kitab ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$dataKitab = $stmt->fetchAll();

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar kitab Toko Pondok beserta kode, harga, dan bidang ilmu.">
    <title>Daftar Kitab Toko Pondok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <h1>Daftar Kitab Toko Pondok</h1>
        <p>Daftar kitab berdasarkan bidang ilmu</p>
    </header>

    <main class="container">
        <section aria-labelledby="daftar-heading">
            <h2 id="daftar-heading">Daftar Kitab</h2>
            <p class="count">Jumlah data: <strong><?= count($dataKitab) ?></strong></p>

            <?php if ($dataKitab): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Judul Kitab</th>
                                <th scope="col">Bidang</th>
                                <th scope="col">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dataKitab as $index => $kitab): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($kitab['kode']) ?></td>
                                    <td><?= e($kitab['judul_kitab']) ?></td>
                                    <td><?= e($kitab['nama_bidang']) ?></td>
                                    <td><?= e(rupiah($kitab['harga'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty">Belum ada data kitab.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> Daftar Kitab Toko Pondok — Praktik RPL Kelas X</p>
    </footer>
</body>
</html>
