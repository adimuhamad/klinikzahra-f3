<h1>Daftar Produk dari Model</h1>
<table border="1">
    <tr>
        <th>Nama Produk</th>
        <th>Harga</th>
    </tr>
    <?php foreach (($isi_tabel?:[]) as $item): ?>
        <tr>
            <td><?= ($item['nama_produk']) ?></td>
            <td>Rp <?= ($item['harga']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>