<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     @vite(['resources/css/app.css', 'resources/js/app.js'])



   
    <title>معرض السيارات</title>  
</head>
<body>
    <header>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
          <nav class="navbar" style="background-color: rgb(73, 11, 139);">
            <div class="container-fluid">
            <ul class="list-inline text-white mb-0">
                <li class="list-inline-item">معرض الشرق للسيارات</li>
                <li class="list-inline-item">الماركات</li>
                <li class="list-inline-item">الدعم الفني</li>
                <li class="list-inline-item">فرعنا</li>
            </ul>
        <div>
          <img src="{{ asset('images/22078347_1089.jpg') }}" class="rounded-circle" width="60" height="60">
          </div>
           </div>
    </nav>
</header>



<main>
  @yield('content')
</main>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<footer class="bg-dark text-white   pt-5 pb-4 mt-5">
    <div class="container text-center text-md-end">
        <div class="row text-center text-md-end">

            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">معرض النخبة للسيارات</h5>
                <p>وجهتكم الأولى للسيارات الفاخرة والاقتصادية. نوفر لك الجودة، الضمان، وأفضل حلول التمويل في المملكة.</p>
                <div class="mt-4">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-x-twitter fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-snapchat fa-lg"></i></a>
                </div>
            </div>

            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">أسطولنا</h5>
                <p><a href="#" class="text-white text-decoration-none">سيارات سيدان</a></p>
                <p><a href="#" class="text-white text-decoration-none">سيارات SUV</a></p>
                <p><a href="#" class="text-white text-decoration-none">السيارات الرياضية</a></p>
                <p><a href="#" class="text-white text-decoration-none">العروض الحصرية</a></p>
            </div>

            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">تواصل معنا</h5>
                <p><i class="fas fa-home me-2"></i> الرياض، طريق الملك فهد</p>
                <p><i class="fas fa-envelope me-2"></i> info@carshow.com</p>
                <p><i class="fas fa-phone me-2"></i> +966 500 000 000</p>
                <p><i class="fas fa-headset me-2"></i> 800 123 4567</p>
            </div>

            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">النشرة البريدية</h5>
                <p>اشترك للحصول على آخر تحديثات الأسعار والموديلات الجديدة.</p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="بريدك الإلكتروني">
                    <button class="btn btn-primary" type="button">اشترك</button>
                </div>
            </div>

        </div>

        <hr class="mb-4">

        <div class="row align-items-center">
            <div class="col-md-7 col-lg-8">
                <p>© 2026 جميع الحقوق محفوظة لـ:
                    <a href="#" style="text-decoration: none;">
                        <strong class="text-primary">معرض النخبة للسيارات</strong>
                    </a>
                </p>
            </div>
            <div class="col-md-5 col-lg-4">
                <div class="text-center text-md-start">
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-white small">سياسة الخصوصية</a></li>
                        <li class="list-inline-item"><a href="#" class="text-white small">الشروط والأحكام</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>



</footer>
</body>
</html>