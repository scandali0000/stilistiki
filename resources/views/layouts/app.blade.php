<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Незн</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
  <!-- ================= HEADER ================= -->
<header class="header">
    <a href="{{ route('index') }}" class="logo">пока хз</a>

    <div class="header-right" id="nav">
        <a href="{{ route('catalog') }}">каталог</a>
        <a href="{{ route('index') }}#about">о нас</a>

        @auth
            <a href="{{ route('profile') }}">{{ auth()->user()->name }}</a>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">выйти</button>
            </form>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin') }}">админ-панель</a>
            @endif
        @endauth

        @guest
            <a href="{{ route('loginShow') }}">войти</a>
            <a href="{{ route('registerShow') }}">регистрация</a>
        @endguest
    </div>

    <div class="burger" id="burger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>
  <!-- ================= MAIN ================= -->
  <main class="container">
    @yield('content')
  </main>

  <!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="footer-big">
        ТЫ — ЭТО ОБРАЗ
    </div>

    <div class="footer-bottom">

        <div class="footer-left">
            <p>© 2026 Сватова Дарина</p>
        </div>

        <div class="footer-right">
            <a href="#">Email: superpuper@gmail.com</a>
            <a href="#">Телефон: 8 (800) 555 35 35</a>
            <a href="#">Адрес: Казань, ул. Суперпупер, 56</a>
        </div>

    </div>

</footer>


  <!-- ================= SCRIPTS ================= -->
  <script>
    

    // аккордеон
    document.querySelectorAll('.accordion-item').forEach(item => {
      item.addEventListener('click', () => {
        item.classList.toggle('active');
      });
    });
  </script>

  <script>
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');

    burger.addEventListener('click', () => {
        nav.classList.toggle('active');
    });
</script>
<script>
const slides = document.querySelectorAll('.slide');
const prevBtn = document.getElementById('prevSlide');
const nextBtn = document.getElementById('nextSlide');

let currentIndex = 0;

function updateSlider(){
    slides.forEach((slide, index)=>{
        slide.classList.remove('active');
        // Делаем активным текущий слайд
        if(index === currentIndex) slide.classList.add('active');
    });
    // сдвиг контейнера чтобы активный был по центру
    const slider = document.querySelector('.image-slider');
    const offset = slides[currentIndex].offsetLeft - slider.offsetWidth/2 + slides[currentIndex].offsetWidth/2;
    slider.scrollTo({left: offset, behavior: 'smooth'});
}

prevBtn.addEventListener('click', ()=>{
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlider();
});

nextBtn.addEventListener('click', ()=>{
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
});

// начальный рендер
updateSlider();
</script>
</body>

</html>