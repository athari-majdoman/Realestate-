
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مكتب سلطنة عمان</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">مكتب سلطنة عمان</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">من نحن</a></li>
        <li class="nav-item"><a class="nav-link" href="#packages">الباقات</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">اتصل بنا</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero d-flex align-items-center text-center">
  <div class="container">
    <h1 class="display-5 fw-bold">استمتع بتجربة سفر لا تُنسى</h1>
    <p class="lead">باقات سياحية مميزة داخل وخارج سلطنة عمان</p>
    <a href="#packages" class="btn btn-light mt-3">استعرض الباقات</a>
  </div>
</header>

<section id="about" class="py-5 bg-light text-center">
  <div class="container">
    <h2>من نحن</h2>
    <p>نحن مكتب سلطنة عمان للسياحة، نقدم خدمات تنظيم الرحلات داخل وخارج السلطنة بخبرة تفوق 10 سنوات.</p>
  </div>
</section>

<section id="packages" class="container py-5">
  <h2 class="text-center mb-4">باقاتنا السياحية</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="assets/images/hero.jpg" class="card-img-top" alt="رحلة">
        <div class="card-body">
          <h5 class="card-title">رحلة مسقط</h5>
          <p class="card-text">3 أيام في مسقط مع إقامة فندقية.</p>
          <a href="#" class="btn btn-primary">احجز الآن</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="assets/images/hero.jpg" class="card-img-top" alt="رحلة">
        <div class="card-body">
          <h5 class="card-title">جولات الجبل الأخضر</h5>
          <p class="card-text">استكشف الجبال والمناظر الطبيعية.</p>
          <a href="#" class="btn btn-primary">احجز الآن</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="contact" class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-4">اتصل بنا</h2>
    <form action="contact.php" method="post" class="mx-auto" style="max-width:500px;">
      <input type="text" name="name" class="form-control mb-3" placeholder="اسمك" required>
      <input type="email" name="email" class="form-control mb-3" placeholder="بريدك الإلكتروني" required>
      <textarea name="message" rows="4" class="form-control mb-3" placeholder="رسالتك" required></textarea>
      <button type="submit" class="btn btn-danger w-100">إرسال</button>
    </form>
  </div>
</section>

<footer class="text-center py-3">
  <p class="mb-1">© 2025 مكتب سلطنة عمان للسياحة</p>
  <small>واتساب: <a href="https://wa.me/96897454075" class="text-warning">+96897454075</a> | إنستغرام: <a href="https://instagram.com/a_az97" class="text-warning">@a_az97</a></small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
