<?php
include "db.php";
session_start();

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if($res->num_rows > 0){
        $_SESSION['admin'] = $user;
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل دخول الأدمن</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0b0b12] text-white flex items-center justify-center min-h-screen px-4">

<div class="absolute top-5 left-5">
    <button id="langToggle" class="bg-white/10 hover:bg-white/20 px-3 py-2 rounded-xl text-sm font-bold">
        E
    </button>
</div>

<div class="w-full max-w-md bg-[#151520]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-6">

    <h1 class="text-2xl font-bold text-center mb-6"
        data-ar="تسجيل دخول الأدمن"
        data-en="Admin Login">
        تسجيل دخول الأدمن
    </h1>

    <form method="POST" class="space-y-3">

        <input name="username"
               placeholder="اسم المستخدم"
               data-placeholder-ar="اسم المستخدم"
               data-placeholder-en="Username"
               class="w-full p-3 rounded-xl bg-black border border-white/20"
               required>

        <input type="password"
               name="password"
               placeholder="كلمة المرور"
               data-placeholder-ar="كلمة المرور"
               data-placeholder-en="Password"
               class="w-full p-3 rounded-xl bg-black border border-white/20"
               required>

        <button name="login"
                class="w-full bg-red-600 hover:bg-red-500 p-3 rounded-xl font-bold"
                data-ar="دخول"
                data-en="Login">
            دخول
        </button>

    </form>

</div>

<script>
let currentLang = 'ar';

document.getElementById('langToggle').addEventListener('click', function () {
    currentLang = currentLang === 'ar' ? 'en' : 'ar';

    document.documentElement.lang = currentLang;
    document.documentElement.dir = currentLang === 'ar' ? 'rtl' : 'ltr';

    document.querySelectorAll('[data-ar]').forEach(el => {
        el.textContent = currentLang === 'ar' ? el.dataset.ar : el.dataset.en;
    });

    document.querySelectorAll('[data-placeholder-ar]').forEach(el => {
        el.placeholder = currentLang === 'ar'
            ? el.dataset.placeholderAr
            : el.dataset.placeholderEn;
    });

    document.getElementById('langToggle').textContent = currentLang === 'ar' ? 'E' : 'ع';
});
</script>

</body>
</html>