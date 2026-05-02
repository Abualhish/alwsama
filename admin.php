<?php
include "db.php";
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

/* إضافة خدمة */
if(isset($_POST['add_service'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $imageName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $path = "uploads/";
    $file = $path . time() . "_" . $imageName;

    move_uploaded_file($tmp, $file);

    $conn->query("INSERT INTO services(name,description,price,image)
    VALUES('$name','$desc','$price','$file')");
}

/* حذف خدمة */
if(isset($_GET['delete_service'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM services WHERE id=$id");
}

/* الطلبات */
if(isset($_GET['action'])){
    $id = $_GET['id'];

    if($_GET['action'] == 'accept'){
        $conn->query("UPDATE requests SET status='accepted' WHERE id=$id");
    }

    if($_GET['action'] == 'reject'){
        $conn->query("UPDATE requests SET status='rejected' WHERE id=$id");
    }

    if($_GET['action'] == 'delete'){
        $conn->query("DELETE FROM requests WHERE id=$id");
    }
}

$services = $conn->query("SELECT * FROM services ORDER BY id DESC");
$requests = $conn->query("SELECT * FROM requests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة التحكم</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0b0b12] text-white">

<!-- الهيدر -->
<header class="fixed top-0 right-0 left-0 z-50">
  <div class="backdrop-blur-xl bg-black/40 border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">

      <h1 class="text-lg sm:text-xl font-bold"
          data-ar="لوحة تحكم الوسامة"
          data-en="Al Wasama Dashboard">
          لوحة تحكم الوسامة
      </h1>

      <div class="flex gap-2">
        <button id="langToggle" class="bg-white/10 hover:bg-white/20 px-3 py-2 rounded-xl text-sm font-bold">
          E
        </button>

        <a href="logout.php"
           class="bg-red-600 px-4 py-2 rounded-xl"
           data-ar="خروج"
           data-en="Logout">
           خروج
        </a>
      </div>

    </div>
  </div>
</header>

<div class="h-24"></div>

<div class="max-w-6xl mx-auto px-4 sm:px-6">

<!-- الخدمات -->
<h2 class="text-red-400 text-xl mb-4"
    data-ar="إدارة الخدمات"
    data-en="Services Management">
    إدارة الخدمات
</h2>

<form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-4 gap-3 mb-8">

<input name="name"
placeholder="اسم الخدمة"
data-placeholder-ar="اسم الخدمة"
data-placeholder-en="Service Name"
class="p-3 bg-black border border-white/20 rounded-xl">

<input name="description"
placeholder="الوصف"
data-placeholder-ar="الوصف"
data-placeholder-en="Description"
class="p-3 bg-black border border-white/20 rounded-xl">

<input name="price"
placeholder="السعر"
data-placeholder-ar="السعر"
data-placeholder-en="Price"
class="p-3 bg-black border border-white/20 rounded-xl">

<input type="file" name="image"
class="p-3 bg-black border border-white/20 rounded-xl">

<button name="add_service"
        class="bg-red-600 hover:bg-red-500 p-3 rounded-xl md:col-span-4"
        data-ar="إضافة خدمة"
        data-en="Add Service">
    إضافة خدمة
</button>

</form>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-10">

<?php while($s = $services->fetch_assoc()){ ?>

<div class="bg-[#151520]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-4">

<img src="<?= $s['image'] ?>" class="rounded-xl mb-3 w-full h-48 object-cover">

<h3 class="text-red-400 font-bold"><?= $s['name'] ?></h3>
<p class="text-gray-300 text-sm mt-2"><?= $s['description'] ?></p>
<p class="text-green-400 mt-2"><?= $s['price'] ?></p>

<a href="?delete_service=1&id=<?= $s['id'] ?>"
class="text-red-500 mt-3 inline-block"
onclick="return confirm('حذف الخدمة؟')">
Delete
</a>

</div>

<?php } ?>

</div>

<!-- الطلبات -->
<h2 class="text-green-400 text-xl mb-4"
    data-ar="إدارة الطلبات"
    data-en="Orders Management">
    إدارة الطلبات
</h2>

<div class="grid gap-4">

<?php while($r = $requests->fetch_assoc()){ ?>

<div class="bg-[#151520]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-5">

<h3 class="font-bold"><?= $r['name'] ?></h3>
<p class="text-gray-300"><?= $r['phone'] ?></p>

<!-- 📍 الموقع -->
<p class="text-blue-300">📍 <?= $r['location'] ?></p>

<!-- 📝 التفاصيل -->
<p class="text-gray-400 text-sm mt-2"><?= $r['details'] ?></p>

<p class="text-gray-300"><?= $r['service'] ?></p>

<!-- ⭐ الحالة بالألوان -->
<p class="mt-2 font-bold">
<?php
if($r['status'] == 'accepted'){
    echo '<span class="text-green-400">تم التواصل</span>';
}
elseif($r['status'] == 'rejected'){
    echo '<span class="text-red-400">مرفوض</span>';
}
else{
    echo '<span class="text-yellow-400">قيد الانتظار</span>';
}
?>
</p>

<!-- الأزرار -->
<div class="flex gap-2 mt-3">

<a href="?action=accept&id=<?= $r['id'] ?>"
class="bg-green-600 px-3 py-1 rounded-xl"
data-ar="تم التواصل"
data-en="Accept">
تم التواصل
</a>

<a href="?action=reject&id=<?= $r['id'] ?>"
class="bg-red-600 px-3 py-1 rounded-xl"
data-ar="رفض"
data-en="Reject">
رفض
</a>

<a href="?action=delete&id=<?= $r['id'] ?>"
class="bg-gray-700 px-3 py-1 rounded-xl"
data-ar="حذف"
data-en="Delete">
حذف
</a>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- اللغة -->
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

document.getElementById('langToggle').textContent =
currentLang === 'ar' ? 'E' : 'ع';

});
</script>

</body>
</html>