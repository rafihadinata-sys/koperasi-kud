<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'staf') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("ID tidak valid"); }

mysqli_query($conn, "UPDATE shu_anggota SET status_bayar=1, tanggal_bayar=CURDATE() WHERE id_shu=$id");

header("Location: ".$_SERVER['HTTP_REFERER']);
exit;
