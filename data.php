<?php

    header("Content-Type: application/json");

    require_once "config/db_norm.php";

    $sqlQuery = "SELECT * FROM cat ORDER BY cat_id";
    $result = mysqli_query($conn, $sqlQuery);

    $data = array();

    foreach($result as $row) {
        $data[] = $row;
    }

    mysqli_close($conn);

    echo json_encode($data);

?>