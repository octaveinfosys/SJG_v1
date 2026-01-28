<?php
require_once './DB.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['croppedImage'])) {
    $uploadDir = 'uploads/details/'; // Ensure this directory exists with proper permissions
    $companyId = isset($_POST['cid']) ? intval($_POST['cid']) : 0;
    $imageIndex = isset($_POST['imageIndex']) ? intval($_POST['imageIndex']) : 1;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // ✅ Purani Image Ko Delete Karne Ka Code with Debugging
    if ($companyId > 0) {
        $query = "SELECT image{$imageIndex} FROM company_details WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && !empty($row["image{$imageIndex}"])) {
    $oldImagePath = $uploadDir . $row["image{$imageIndex}"];
    
    if (!file_exists($oldImagePath)) {
        error_log("⚠ File not found: " . $oldImagePath);
    } else {
        if (!unlink($oldImagePath)) {
            error_log("❌ Failed to delete: " . $oldImagePath);
        } else {
            error_log("✅ Successfully deleted: " . $oldImagePath);
        }
    }
}
    }

    $allowedTypes = ['image/webp'];
    $resolutions = [
        1 => [800, 1200],
        2 => [800, 1200],
        3 => [800, 1200],
        4 => [1920, 1280]
    ];

    if (!isset($resolutions[$imageIndex])) {
        echo json_encode(["status" => "error", "message" => "Invalid image index."]);
        exit;
    }

    list($newWidth, $newHeight) = $resolutions[$imageIndex];
    $fileTmpPath = $_FILES['croppedImage']['tmp_name'];
    $fileType = $_FILES['croppedImage']['type'];

    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type."]);
        exit;
    }

    $imageName = time() . "_img" . $imageIndex . ".webp";
    $destination = $uploadDir . $imageName;

    // ✅ Resize Image
    $image = imagecreatefromwebp($fileTmpPath);
    if ($image === false) {
        echo json_encode(["status" => "error", "message" => "Failed to create image."]);
        exit;
    }

    $resizedImage = imagescale($image, $newWidth, $newHeight);
    if ($resizedImage === false) {
        echo json_encode(["status" => "error", "message" => "Failed to resize image."]);
        exit;
    }

    if (imagewebp($resizedImage, $destination, 80)) {
        // ✅ Database Update New Image Name
        $updateQuery = "UPDATE company_details SET image{$imageIndex} = ? WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("si", $imageName, $companyId);
        $stmt->execute();

        echo json_encode(["status" => "success", "file" => $imageName]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save image."]);
    }

    imagedestroy($image);
    imagedestroy($resizedImage);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
