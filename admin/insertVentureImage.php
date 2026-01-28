<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the file was uploaded without errors
    if (isset($_FILES['croppedImage']) && $_FILES['croppedImage']['error'] == 0) {
        $fileTmpPath = $_FILES['croppedImage']['tmp_name'];
        $fileName = $_FILES['croppedImage']['name'];
        $fileSize = $_FILES['croppedImage']['size'];
        $fileType = $_FILES['croppedImage']['type'];
        $imageName = time(). $fileName;
        // Define allowed file types
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (in_array($fileType, $allowedTypes)) {
            // Save the cropped image
            $destination = 'uploads/venture/' . $imageName; // Ensure the uploads directory exists
            if (move_uploaded_file($fileTmpPath, $destination)) {
                echo $destination;
            } else {
                echo "Error moving the uploaded file.";
            }
        } else {
            echo "Error: Unsupported file type.";
        }
    } else {
        echo "Error: " . $_FILES['croppedImage']['error'];
    }
} else {
    echo "Invalid request.";
}