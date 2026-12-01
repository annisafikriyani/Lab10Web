<h2>Daftar Artikel</h2>
<?php
if (!empty($_SESSION["flash"])) {
    echo '<p class="sukses">' . htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") . '</p>';
    unset($_SESSION["flash"]);
}
try {
    $db = new Database();
    $artikel = $db->getAllArtikel();
} catch (Throwable $e) {
    echo '<p class="gagal">Tidak dapat terhubung ke database. Periksa config.php dan service MySQL.</p>';
    $artikel = [];
}
?>
<p><a href="<?= htmlspecialchars($base) ?>/artikel/tambah">+ Tambah Artikel</a></p>
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php if (!$artikel): ?>
        <tr><td colspan="7">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($artikel as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($a["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($a["kategori"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($a["status"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($a["tag"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($a["created_at"], ENT_QUOTES, "UTF-8") ?></td>
        <td>
            <a href="<?= htmlspecialchars($base) ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form method="post" action="<?= htmlspecialchars($base) ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?');">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
