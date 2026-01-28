<?php
require_once './DB.php';

function uploadImage($file, $uploadDir = "uploads/details/") {
    if (!empty($file['name'])) {

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = time() . "_" . basename($file['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $filename;
        }
    }
    return null; // 👈 logo optional
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cid          = $_POST['cid'];
    $company_text = $_POST['company_text'];

    $image1 = $_POST['image1'] ?? null;
    $image2 = $_POST['image2'] ?? null;
    $image3 = $_POST['image3'] ?? null;
    $image4 = $_POST['image4'] ?? null;
    $image5 = $_POST['image5'] ?? null;
    $image6 = $_POST['image6'] ?? null;
    $image7 = $_POST['image7'] ?? null;
    $image8 = $_POST['image8'] ?? null;

    $short_text  = $_POST['short_text'] ?? null;
    $bottom_text = $_POST['bottom_text'] ?? null;

    // ✅ Logo may or may not exist
    $company_logo = uploadImage($_FILES['company_logo'] ?? []);

    $sql = "INSERT INTO company_details
        (cid, logo, content, image1, image2, image3, image4, image5, image6, image7, image8, short_text, bottom_text)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "issssssssssss",
        $cid,
        $company_logo,   // 👈 NULL allowed
        $company_text,
        $image1,
        $image2,
        $image3,
        $image4,
        $image5,
        $image6,
        $image7,
        $image8,
        $short_text,
        $bottom_text
    );

    if ($stmt->execute()) {
        header("Location: view_company_details?success=1");
        exit;
    } else {
        echo "Insert Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
