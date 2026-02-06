<?php
session_start();
header("Content-Security-Policy: default-src 'self'; script-src 'self'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="shortcut icon" href="../Resources/hmbct.png" />
</head>
<body>

<div style="background-color:#c9c9c9;padding:15px;">
      <button type="button" name="homeButton" onclick="location.href='../homepage.html';">Home Page</button>
      <button type="button" name="mainButton" onclick="location.href='fileupl.html';">Main Page</button>
</div>
<div align="center">
<form action="" method="post" enctype="multipart/form-data">
    <br>
    <b>Select image : </b>
    <input type="file" name="file" id="file" style="border: solid;">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <input type="submit" value="Submit" name="submit">
</form>
</div>
<?php

if (isset($_POST["submit"])) {
    // CSRF validation
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $target_dir = "uploads/";
    $max_size = 2 * 1024 * 1024; // 2MB limit
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];

    $original_name = $_FILES["file"]["name"];
    $tmp_name = $_FILES["file"]["tmp_name"];
    $file_size = $_FILES["file"]["size"];
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    // Validate extension
    if (!in_array($ext, $allowed_extensions, true)) {
        echo "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
    }
    // Validate file size
    elseif ($file_size > $max_size) {
        echo "Error: File size exceeds the 2MB limit.";
    }
    else {
        // Server-side MIME type validation using finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected_mime = $finfo->file($tmp_name);

        if (!in_array($detected_mime, $allowed_mimes, true)) {
            echo "Error: Invalid file type detected.";
        }
        // Additional image validation
        elseif (!getimagesize($tmp_name)) {
            echo "Error: File is not a valid image.";
        }
        else {
            // Generate random filename to prevent path traversal and overwrites
            $safe_name = bin2hex(random_bytes(16)) . '.' . $ext;
            $target_file = $target_dir . $safe_name;

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            if (move_uploaded_file($tmp_name, $target_file)) {
                echo "File uploaded successfully as " . htmlspecialchars($safe_name, ENT_QUOTES, 'UTF-8');
            } else {
                echo "Error: Failed to upload file.";
            }
        }
    }
}
?>

</body>
</html>
