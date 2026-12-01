<?php
session_start();
ob_start(); // supaya header('Location') tetap bisa dipakai setelah template dimuat

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$base = $config["base_url"];

// Ambil path: utamakan PATH_INFO, cadangan dari REQUEST_URI
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "";
    if (strpos($uri, $base) === 0) $uri = substr($uri, strlen($base));
    if (strpos($uri, "/index.php") === 0) $uri = substr($uri, strlen("/index.php"));
    $path = $uri;
}
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
