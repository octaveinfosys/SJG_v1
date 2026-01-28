<?php
require_once './DB.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['cid'];
    $company_text = $_POST['company_text'];

    function deleteOldImage($column, $id, $targetDir) {
        global $conn;
        $sql = "SELECT $column FROM company_details WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!empty($row[$column])) {
            $oldImagePath = $targetDir . $row[$column];
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $stmt->close();
    }

    function uploadImage($fileInput, $targetDir) {
        if (!empty($_FILES[$fileInput]['name']) && $_FILES[$fileInput]['error'] == 0) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES[$fileInput]['type'], $allowedTypes)) {
                return null;
            }

            $fileName = time() . "_" . basename($_FILES[$fileInput]['name']);
            $targetPath = $targetDir . $fileName;
            if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $targetPath)) {
                return $fileName;
            }
        }
        return null;
    }

    // ** Handling Normal & Cropped Images **
    $logo = !empty($_POST['logo']) ? $_POST['logo'] : uploadImage("company_logo", "uploads/details/");
    $image4 = !empty($_POST['image4']) ? $_POST['image4'] : uploadImage("image4", "uploads/details/");
    $image1 = !empty($_POST['image1']) ? $_POST['image1'] : uploadImage("image1", "uploads/details/");
    $image2 = !empty($_POST['image2']) ? $_POST['image2'] : uploadImage("image2", "uploads/details/");
    $image3 = !empty($_POST['image3']) ? $_POST['image3'] : uploadImage("image3", "uploads/details/");

    // ** Deleting Old Images If New Uploaded **
    if ($logo && $logo !== $_POST['logo']) deleteOldImage('logo', $id, "uploads/details/");
    if ($image4 && $image4 !== $_POST['image4']) deleteOldImage('image4', $id, "uploads/details/");
    if ($image1 && $image1 !== $_POST['image1']) deleteOldImage('image1', $id, "uploads/details/");
    if ($image2 && $image2 !== $_POST['image2']) deleteOldImage('image2', $id, "uploads/details/");
    if ($image3 && $image3 !== $_POST['image3']) deleteOldImage('image3', $id, "uploads/details/");

    // ** Updating Database **
    $update_sql = "UPDATE company_details SET 
                  content = ?, 
                  logo = COALESCE(NULLIF(?, ''), logo), 
                  image4 = COALESCE(NULLIF(?, ''), image4), 
                  image1 = COALESCE(NULLIF(?, ''), image1), 
                  image2 = COALESCE(NULLIF(?, ''), image2), 
                  image3 = COALESCE(NULLIF(?, ''), image3) 
                  WHERE id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssssi", $company_text, $logo, $image4, $image1, $image2, $image3, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Company details updated successfully!'); window.location.href = 'view_company_details.php';</script>";
    } else {
        echo "<script>alert('Error updating details: " . $stmt->error . "');</script>";
    }
    
    $stmt->close();
    $conn->close();
}
?>
