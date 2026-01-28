<?php
require_once('DB.php');

if (isset($_GET['id']) && isset($_GET['direction'])) {
    $id = $_GET['id'];
    $direction = $_GET['direction'];

    // Current order fetch karna
    $result = mysqli_query($conn, "SELECT `order` FROM venture WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    $current_order = $row['order'];

    if ($direction == "up") {
        $new_order = $current_order - 1;
    } else {
        $new_order = $current_order + 1;
    }

    // Swap values in DB
    mysqli_query($conn, "UPDATE venture SET `order` = $current_order WHERE `order` = $new_order");
    mysqli_query($conn, "UPDATE venture SET `order` = $new_order WHERE id = $id");

    header("Location: view_venture.php");
}
?>
