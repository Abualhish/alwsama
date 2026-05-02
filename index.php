<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>مؤسسة الوسامة</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0b0b12] text-white">

<!-- الهيدر -->
<header class="fixed top-0 right-0 left-0 z-50">
  <div class="backdrop-blur-xl bg-black/40 border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">

      <div>
        <h1 class="text-lg sm:text-2xl font-bold" data-ar="مؤسسة الوسامة" data-en="Al Wasama Establishment">
          مؤسسة الوسامة
        </h1>
        <p class="text-xs sm:text-sm text-gray-300 mt-1" data-ar="صبيا - الخالدية" data-en="Sabya - Al Khalidiyah">
          صبيا - الخالدية
        </p>
      </div>

      <div class="flex items-center gap-2 sm:gap-3">
        <button id="langToggle" class="bg-white/10 hover:bg-white/20 px-3 py-2 rounded-xl text-sm font-bold">
          E
        </button>

        <a href="#form" class="bg-red-600 hover:bg-red-500 px-3 sm:px-4 py-2 rounded-xl text-sm sm:text-base"
           data-ar="اطلب الآن" data-en="Order Now">
          اطلب الآن
        </a>
      </div>

    </div>
  </div>
</header>

<div class="h-24"></div>

<!-- العنوان الرئيسي -->
<section class="text-center px-4 sm:px-6 py-8 sm:py-10">
  <h2 class="text-2xl sm:text-5xl font-bold mb-4"
      data-ar="صيانة مكيفات احترافية "
      data-en="Professional Air Conditioner Services ">
    صيانة مكيفات احترافية 
  </h2>

  <p class="text-gray-300 max-w-2xl mx-auto text-sm sm:text-base"
     data-ar="نقدم خدمات تنظيف وصيانة وتركيب المكيفات بأعلى جودة وسرعة في التنفيذ."
     data-en="We provide cleaning, maintenance and installation services with high quality and fast execution.">
    نقدم خدمات تنظيف وصيانة وتركيب المكيفات بأعلى جودة وسرعة في التنفيذ.
  </p>
</section>

<!-- صندوق الشركات والأفراد -->
<section class="max-w-6xl mx-auto px-4 sm:px-6">

<div class="bg-gradient-to-r from-red-600/20 to-purple-600/20 border border-white/10 rounded-2xl p-5 sm:p-6 text-center backdrop-blur-lg">

  <h2 class="text-xl sm:text-3xl font-bold mb-3"
      data-ar="العمل مع الشركات والأفراد"
      data-en="Working with Companies and Individuals">
    العمل مع الشركات والأفراد
  </h2>

  <p class="text-gray-300 text-sm sm:text-base"
     data-ar="نقدم خدمات صيانة المكيفات لجميع العملاء بجودة عالية وسرعة تنفيذ."
     data-en="We provide air conditioner services for all clients with high quality and fast delivery.">
    نقدم خدمات صيانة المكيفات لجميع العملاء بجودة عالية وسرعة تنفيذ.
  </p>

</div>

</section>

<!-- مكيفات مركزي -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 mt-6">

<div class="bg-[#151520] border border-white/10 rounded-2xl p-5 sm:p-6 text-center shadow-lg">

  <h2 class="text-lg sm:text-2xl font-bold text-red-400 mb-2"
      data-ar="تركيب مكيفات مركزي مع الشراء والتواصل"
      data-en="Central AC Installation with Purchase and Contact">
    تركيب مكيفات مركزي مع الشراء والتواصل
  </h2>

  <p class="text-gray-300 text-sm sm:text-base"
     data-ar="نوفر تركيب مكيفات مركزية مع إمكانية الشراء والتواصل المباشر."
     data-en="We provide central air conditioning installation with purchase and direct contact.">
    نوفر تركيب مكيفات مركزية مع إمكانية الشراء والتواصل المباشر.
  </p>

</div>

</section>

<!-- الخدمات -->
<section id="services" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

<h2 class="text-xl sm:text-2xl text-red-400 mb-6"
    data-ar="خدماتنا"
    data-en="Our Services">
  خدماتنا
</h2>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

<?php
$res = $conn->query("SELECT * FROM services ORDER BY id DESC");

while($row = $res->fetch_assoc()){
?>

<div class="bg-[#151520] rounded-2xl p-4 border border-white/10 hover:scale-[1.02] transition">

<img src="<?= $row['image'] ?>" class="rounded-xl mb-3 w-full h-48 object-cover">

<h3 class="text-red-400 font-bold text-lg"><?= $row['name'] ?></h3>

<p class="text-gray-300 text-sm mt-2"><?= $row['description'] ?></p>

<p class="text-green-400 mt-3 font-semibold">﷼ <?= $row['price'] ?></p>

</div>

<?php } ?>

</div>

</section>

<!-- الطلب -->
<section id="form" class="max-w-md mx-auto px-4 sm:px-6 py-10">

<h2 class="text-lg sm:text-xl text-green-400 mb-4"
    data-ar="اطلب خدمة الآن"
    data-en="Request a Service">
  اطلب خدمة الآن
</h2>

<form action="send.php" method="POST" class="space-y-3">

<input name="name" placeholder="الاسم"
class="w-full p-3 rounded-xl bg-black border border-white/20" required>

<input name="phone" placeholder="رقم التواصل"
class="w-full p-3 rounded-xl bg-black border border-white/20" required>

<input name="location" placeholder="الموقع"
class="w-full p-3 rounded-xl bg-black border border-white/20" required>

<textarea name="details" placeholder="تفاصيل الخدمة"
class="w-full p-3 rounded-xl bg-black border border-white/20"></textarea>

<select name="service"
class="w-full p-3 rounded-xl bg-black border border-white/20">

<option>اختر الخدمة</option>

<?php
$res = $conn->query("SELECT name FROM services ORDER BY id DESC");
while($s = $res->fetch_assoc()){
echo "<option>".$s['name']."</option>";
}
?>

</select>

<button class="w-full bg-red-600 hover:bg-red-500 p-3 rounded-xl font-bold">
إرسال الطلب
</button>

</form>

<p class="text-gray-400 text-xs mt-3 text-center">
هذا الطلب فقط مبدئي سيتم التواصل معك عن باقي المعلومات
</p>

</section>

<!-- الفوتر -->
<footer class="text-center p-6 border-t border-white/10 text-gray-400 text-xs sm:text-sm space-y-1">
  <p data-ar="الموقع: صبيا - الخالدية" data-en="Location: Sabya - Al Khalidiyah">
    الموقع: صبيا - الخالدية
  </p>

  <p data-ar="السجل التجاري: 123456789 | رقم التواصل: 0535702869"
     data-en="Commercial Registration: 123456789 | Contact number: 0535702869">
    السجل التجاري: 59063306384 | رقم التواصل: 0535702869
  </p>
</footer>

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