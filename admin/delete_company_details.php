<?php

require_once './DB.php';

$id = $_POST['id'];

// Pehle database se image filenames fetch karein
$sql = "SELECT * FROM company_details WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if ($row) {
    // ✅ Aapka actual image folder path
    $folderPath = "uploads/details/";

    // ✅ File paths banayein
    $logo = $folderPath . $row['logo'];
    $full_image = $folderPath . $row['full_image'];
    $image1 = $folderPath . $row['image1'];
    $image2 = $folderPath . $row['image2'];
    $image3 = $folderPath . $row['image3'];
    $image3 = $folderPath . $row['image4'];
    $image3 = $folderPath . $row['image5'];
    $image3 = $folderPath . $row['image6'];
    $image3 = $folderPath . $row['image7'];
    $image3 = $folderPath . $row['image8'];

    // ✅ Debugging ke liye function
    function deleteFile($filePath) {
        if (!empty($filePath) && file_exists($filePath)) {
            if (unlink($filePath)) {
                echo "Deleted: $filePath <br>";
            } else {
                echo "Error deleting: $filePath <br>";
            }
        } else {
            echo "File not found: $filePath <br>";
        }
    }

    // ✅ Images delete karein
    deleteFile($logo);
    deleteFile($image1);
    deleteFile($image2);
    deleteFile($image3);
    deleteFile($image4);
    deleteFile($image5);
    deleteFile($image6);
    deleteFile($image7);
    deleteFile($image8);

    // ✅ Record delete karein
    $query = "DELETE FROM company_details WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        echo "Record deleted successfully.";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No record found for ID: $id";
}
?>
