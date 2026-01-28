<?php

require_once './DB.php';

$cid = $_POST["cid"];

$new_img1 = $_POST["company_image"];

$sql = "INSERT INTO venture(cid,image) "
        . "VALUES ('$cid','$new_img1')";

    mysqli_query($conn, $sql);
    if ($sql) {
        header("location:view_venture?success= image Added successfully");
    } else {
        header("location:view_venture?failed=There was an error uploading your Data.");
    }
