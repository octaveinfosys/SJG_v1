<?php

require_once './DB.php';

$heading = $_POST["heading"];
$subheading = $_POST["sub-heading"];


$new_img1 = $_POST["company_image"];


$sql = "INSERT INTO company(heading,subheading,image) "
        . "VALUES ('$heading','$subheading','$new_img1')";

    mysqli_query($conn, $sql);
    if ($sql) {
        header("location:view_company?success= image Added successfully");
    } else {
        header("location:view_company?failed=There was an error uploading your Data.");
    }
