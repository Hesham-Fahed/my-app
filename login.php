<?php
require 'config.php';
require 'lang.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];


if (!$email) die(t('invalid_email'));


$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();


if ($user && password_verify($password, $user['password'])) {
$_SESSION['user_id'] = $user['id'];
session_regenerate_id(true);
header("Location: gallery.php");
exit;
} else {
echo t('invalid_login');
}
}
?>


<h2><?= t('login') ?></h2>
<form method="POST">
<?= t('email') ?>: <input name="email" type="email" required><br>
<?= t('password') ?>: <input name="password" type="password" required><br>
<button type="submit"><?= t('login') ?></button>
</form>
<a href="register.php?lang=<?= $lang ?>"><?= t('register') ?></a> | <a href="?lang=ar">عربي</a> | <a href="?lang=en">English</a>