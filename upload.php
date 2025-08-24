<?php
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    echo "✅ Uploaded successfully: <a href='$target_file' target='_blank'>" 
         . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . "</a>";
    echo "<br><a href='index.php'>⬅ Back</a>";
} else {
    echo "❌ Upload failed.";
}
?>
