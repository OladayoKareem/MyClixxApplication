<?php
<?php
// Database connection settings
$host = 'localhost';
$db   = 'your_database_name';
$user = 'your_database_user';
$pass = 'your_database_password';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowedExt)) {
            $destPath = $uploadDir . $fileName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // Prepare data for database
                $filepath = 'uploads/' . $fileName;
                $filetype = $_FILES['image']['type'];
                $filesize = $_FILES['image']['size'];

                // Insert into images table
                $stmt = $conn->prepare("INSERT INTO images (filename, filepath, filetype, filesize) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $fileName, $filepath, $filetype, $filesize);
                if ($stmt->execute()) {
                    echo "Image uploaded and saved to database: <a href='$filepath'>$fileName</a>";
                } else {
                    echo "Image uploaded but database insert failed.";
                }
                $stmt->close();
            } else {
                echo "Error moving uploaded file.";
            }
        } else {
            echo "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    } else {
        echo "No file uploaded or upload error.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
</head>
<body>
    <h2>Upload an Image</h2>
    <form action="image_upload.php" method="post" enctype="multipart/form-data">
        <label for="image">Select image to upload:</label>
        <input type="file" name="image" id="image" accept="image/*" required>
        <input type="submit" value="Upload Image" name="submit">
    </form>
</body>
</html>
<?php
$conn->close();