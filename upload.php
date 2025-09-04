<?php
require 'config.php';
require 'lang.php';


if (!isset($_SESSION['user_id'])) {
header("Location: login.php");
exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
$file = $_FILES['file'];
$allowed = ['jpg','jpeg','png','gif','pdf'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));


if (!in_array($ext, $allowed)) die("File type not allowed.");
if ($file['size'] > 5*1024*1024) die("File too large.");


$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);


$newFileName = uniqid() . '.' . $ext;
$targetFile = $uploadDir . $newFileName;


if (move_uploaded_file($file['tmp_name'], $targetFile)) {
$stmt = $pdo->prepare("INSERT INTO files (user_id, filename) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $newFileName]);
echo t('file_uploaded');
} else {
echo "Error uploading file.";
}
}
?>


<h2><?= t('upload_file') ?></h2>
<form method="POST" enctype="multipart/form-data">
<?= t('select_file') ?>: <input type="file" name="file" required><br>
<button type="submit"><?= t('upload_file') ?></button>
</form>
<a href="gallery.php?lang=<?= $lang ?>"><?= t('gallery') ?></a> | <a href="logout.php?lang=<?= $lang ?>"><?= t('logout') ?></a>
<a href="?lang=ar">عربي</a> | <a href="?lang=en">English</a>