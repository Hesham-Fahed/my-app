<?php
// اللغة الافتراضية
$default_lang = 'en';

// اختيار اللغة من الرابط أو الجلسة
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
} elseif (isset($_SESSION['lang'])) {
    $lang = $_SESSION['lang'];
} else {
    $lang = $default_lang;
}

// مصفوفة الترجمة
$translations = [
    'en' => [
        'register' => 'Register',
        'login' => 'Login',
        'logout' => 'Logout',
        'username' => 'Username',
        'email' => 'Email',
        'password' => 'Password',
        'upload_file' => 'Upload File',
        'gallery' => 'Gallery',
        'select_file' => 'Select file',
        'file_uploaded' => 'File uploaded successfully.',
        'invalid_email' => 'Invalid email.',
        'password_short' => 'Password must be at least 6 characters.',
        'invalid_login' => 'Invalid email or password.',
    ],
    'ar' => [
        'register' => 'تسجيل جديد',
        'login' => 'تسجيل الدخول',
        'logout' => 'تسجيل الخروج',
        'username' => 'اسم المستخدم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'upload_file' => 'رفع ملف',
        'gallery' => 'المعرض',
        'select_file' => 'اختر الملف',
        'file_uploaded' => 'تم رفع الملف بنجاح.',
        'invalid_email' => 'البريد الإلكتروني غير صالح.',
        'password_short' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.',
        'invalid_login' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
    ]
];

// دالة سهلة للترجمة
function t($key) {
    global $translations, $lang;
    return $translations[$lang][$key] ?? $key;
}
?>
