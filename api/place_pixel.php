<?php
header("Content-Type: application/json");
require __DIR__ . "/db.php";
$data = json_decode(file_get_contents("php://input"), true) ?? [];
$action = $data["action"] ?? "place";
if ($action === "reset") {
    $conn->query("DELETE FROM pixels");
    $conn->query("UPDATE mural_stats SET total_edits = 0 WHERE id = 1");
    echo json_encode(["ok" => true, "action" => "reset"]);
    exit;
}
$x = isset($data["x"]) ? (int)$data["x"] : -1;
$y = isset($data["y"]) ? (int)$data["y"] : -1;
if ($x < 0 || $y < 0) { http_response_code(400); echo json_encode(["error" => "Invalid coordinates"]); exit; }
if ($action === "clear") {
    $stmt = $conn->prepare("DELETE FROM pixels WHERE x = ? AND y = ?");
    $stmt->bind_param("ii", $x, $y);
    $stmt->execute();
    $conn->query("UPDATE mural_stats SET total_edits = total_edits + 1 WHERE id = 1");
    echo json_encode(["ok" => true, "action" => "clear", "x" => $x, "y" => $y]);
    exit;
}
$color = preg_match("/#[0-9a-fA-F]{6}$/", $data["color"] ?? "") ? $data["color"] : "#ffffff";
$author = substr(trim($data["author"] ?? "Anonymous"), 0, 50) ?: "Anonymous";
$note = substr(trim($data["note"] ?? ""), 0, 120);
$stmt = $conn->prepare("INSERT INTO pixels (x, y, color, author, note) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE color = VALUES(color), author = VALUES(author), note = VALUES(note)");
$stmt->bind_param("iisss", $x, $y, $color, $author, $note);
$stmt->execute();
$conn->query("UPDATE mural_stats SET total_edits = total_edits + 1 WHERE id = 1");
echo json_encode(["ok" => true, "action" => "place", "x" => $x, "y" => $y, "color" => $color]);
