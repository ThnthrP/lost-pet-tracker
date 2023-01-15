<?php

session_start();
require_once "config/db.php";

$id = $_POST['id'];
$type = $_POST['type'];

if ($type == "districts") {
    $sql = "SELECT * FROM districts WHERE amphure_id='$id' ORDER BY name_th";
} else {
    $sql = "SELECT * FROM amphures WHERE province_id='$id' ORDER BY name_th";
}

$stmt = $conn->prepare($sql);
$stmt->execute();
$arr = $stmt->fetchAll(PDO::FETCH_OBJ);

$html = '';

foreach ($arr as $list) {
    $html .= '<option value=' . $list->id . '>' . $list->name_th . '</option>';
}
echo $html;

