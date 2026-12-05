<?php
header("Content-Type: application/json");
require __DIR__ . "/db.php";
$pixels = [];
$res = $conn->query("SELECT x, y, color, author, note, updated_at FROM pixels");
while ($row = $res->fetch_assoc()) { $pixels[] = $row; }
$stats = $conn->query("SELECT visitor_count, total_edits FROM mural_stats WHERE id = 1")->fetch_assoc();
echo json_encode(["pixels" => $pixels, "stats" => $stats]);
