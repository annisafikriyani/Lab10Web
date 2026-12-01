<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br><br>";

    // Uji insert (prepared statement), termasuk tanda kutip
    $email = "uji" . rand(100, 999) . "@mail.com";
    echo $db->insertUser("Budi O'Connor", $email)
        ? "Insert berhasil.<br>" : "Insert gagal.<br>";

    echo "<h3>Data users</h3><table border='1' cellpadding='6'><tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
    foreach ($db->getAllUsers() as $u) {
        echo "<tr><td>" . (int)$u["id"] . "</td><td>" . htmlspecialchars($u["nama"])
           . "</td><td>" . htmlspecialchars($u["email"]) . "</td></tr>";
    }
    echo "</table>";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
