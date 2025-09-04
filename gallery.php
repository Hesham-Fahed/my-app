<?php
require 'config.php';
require 'lang.php';


if (!isset($_SESSION['user_id'])) {
header("Location: login.php");
exit;
}


$stmt = $pdo->query("SELECT * FROM files ORDER BY upload_time DESC");
$files = $stmt->fetchAll();
?>


<h2><?= t('gallery') ?></h2>
<a href="upload.php?lang=<?= $lang ?>"><?= t('upload_file') ?></a> | <a href="logout.php?lang=<?= $lang ?>"><?= t('logout') ?></a>
<hr>


<?php foreach ($files as $file): ?>
<div style="display:inline-block; margin:10px; text-align:center;">
<img src="uploads/<?= htmlspecialchars($file['filename']) ?>" width="150" loading="lazy"><br>
<?= $file['upload_time'] ?>
</div>
<?php endforeach; ?>


<a href="?lang=ar">عربي</a> | <a href="?lang=en">English</a>