<?php
require 'config.php';
require 'lang.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    if (!$email) die(t('invalid_email'));
    if (strlen($password) < 6) die(t('password_short'));

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password]);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        session_regenerate_id(true);
        header("Location: gallery.php");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) die("Email already registered.");
        die("Database error.");
    }
}
?>

<h2><?= t('register') ?></h2>
<form method="POST">
    <?= t('username') ?>: <input name="username" required><br>
    <?= t('email') ?>: <input name="email" type="email" required><br>
    <?= t('password') ?>: <input name="password" type="password" required><br>
    <button type="submit"><?= t('register') ?></button>
</form>
<a href="login.php?lang=<?= $lang ?>"><?= t('login') ?></a> | 
<a href="?lang=ar">عربي</a> | <a href="?lang=en">English</a>
