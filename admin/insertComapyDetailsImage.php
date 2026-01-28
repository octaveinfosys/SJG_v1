<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['croppedImage'])) {
    $uploadDir = 'uploads/details/'; // Ensure this directory exists with proper permissions
    // ✅ Ensure uploads directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageIndex = isset($_POST['imageIndex']) ? intval($_POST['imageIndex']) : 1;
    $allowedTypes = ['image/webp'];

    // ✅ Define resolutions based on index
    $resolutions = [
        1 => [1715, 495],
        2 => [520, 410],
        3 => [1063, 660],
        4 => [1715, 660],
        5 => [520, 410],
        6 => [1063, 660],
        7 => [1063, 660],
        8 => [520, 410]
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
