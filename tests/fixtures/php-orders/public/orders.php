<?php
$pdo = require __DIR__ . "/../db.php";
$status = $_GET["status"] ?? "open";
$rows = $pdo->query("SELECT id, total FROM orders WHERE status = '" . $status . "'")->fetchAll();
echo json_encode($rows);
