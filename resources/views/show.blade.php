@extends('layouts.app')
@section('content')

<section class="stylist-page">

    <!-- огромный заголовок -->
    <div class="stylist-title">
        <h1 data-text="{{ $fest->title }}">
            {{ $fest->title }}
        </h1>
    </div>

    <!-- картинка -->
   <div class="stylist-hero">

    <div class="stylist-image-big">
        <img src="{{ $fest->image ? asset('storage/'.$fest->image) : asset('img/default.jpg') }}">
    </div>

    <div class="stylist-floating-meta">
        <span class="category">{{ $fest->category }}</span>
        <span class="location">{{ $fest->location }}</span>
    </div>

</div>

   @if($fest->works->count())
<section class="works-section">

    <div class="works-header">
        <span>editorial</span>
        <h2>работы</h2>
    </div>

    <div class="works-editorial">

        @foreach($fest->works as $index => $work)

            <div class="work-item work-{{ $index % 6 }}">
                <img src="{{ asset('storage/'.$work->image) }}">
            </div>

        @endforeach

    </div>

</section>
@endif

    <!-- инфо -->
    <div class="stylist-info">

        <div class="stylist-meta">
            <span>{{ $fest->location }}</span>
        </div>

        <div class="stylist-desc">
            <p>
                {{ $fest->description }}
            </p>
        </div>

        <div class="stylist-bottom">
            <div class="price">
                {{ intval($fest->price) }}
                <span>₽</span>
            </div>

            <form action="{{ route('cart.add', $fest->id) }}" method="POST">
                @csrf
                <button class="ghost-btn">связаться →</button>
            </form>
        </div>

    </div>
<!-- Лайтбокс -->
<div id="lightbox" class="lightbox">
    <span class="close-lightbox">✕</span>
    <img class="lightbox-img" src="" alt="work">
</div>
</section>
<script>
    // Лайтбокс
const lightbox = document.getElementById('lightbox');
const lightboxImg = lightbox.querySelector('.lightbox-img');
const closeBtn = lightbox.querySelector('.close-lightbox');

document.querySelectorAll('.work-item img').forEach(img => {
    img.addEventListener('click', () => {
        lightbox.style.display = 'flex';
        lightboxImg.src = img.src;
    });
});

closeBtn.addEventListener('click', () => {
    lightbox.style.display = 'none';
});

// Закрытие по клику на фон
lightbox.addEventListener('click', e => {
    if(e.target === lightbox) lightbox.style.display = 'none';
});
</script>
<style>

/* ===== СЕКЦИЯ ===== */
.stylist-page{
    padding:120px 10% 10px;
    position:relative;
}

/* ===== ЗАГОЛОВОК ===== */
.stylist-title h1{
    font-size:120px;
    line-height:0.85;
    font-weight:500;
    position:relative;
    z-index:2;
}

.stylist-title h1::after{
    content:attr(data-text);
    position:absolute;
    top:6px;
    left:6px;
    color:#eaeaea;
    z-index:-1;
}




/* ===== ИНФО ===== */
.stylist-info{
    margin-top:80px;
    max-width:600px;
}

/* мета */
.stylist-meta{
    font-size:12px;
    color:#777;
    margin-bottom:20px;
}

/* описание */
.stylist-desc p{
    font-size:22px;
    line-height:1.4;
    font-weight:300;
}

/* ===== НИЖНИЙ БЛОК ===== */
.stylist-bottom{
    margin-top:60px;
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
}

/* цена как арт */
.price{
    font-size:80px;
    font-weight:500;
    line-height:1;
    position:relative;
}

.price span{
    font-size:20px;
    position:absolute;
    top:10px;
    right:-25px;
}

/* кнопка минимализм */
.ghost-btn{
    background:none;
    border:none;
    font-size:14px;
    cursor:pointer;
    position:relative;
}

.ghost-btn::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-3px;
    width:0;
    height:1px;
    background:#111;
    transition:.3s;
}

.ghost-btn:hover::after{
    width:100%;
}

/* ===== HERO IMAGE ===== */

.stylist-hero{
    position:relative;
    margin-top:60px;
}

/* огромная картинка */
.stylist-image-big{
    width:100%;
    max-width:700px;
}

.stylist-image-big{
    width:100%;
    max-width:400px; /* было 900 → уменьшаем */
}

.stylist-image-big img{
    width:100%;
    height:auto; /* ключевая штука */
    
    transform:rotate(-3deg);
    filter:grayscale(100%) contrast(120%);
    transition:.6s ease;

    box-shadow:0 30px 80px rgba(0,0,0,0.15);
}

/* оживает */
.stylist-image-big:hover img{
    transform:rotate(0deg) scale(1.02);
    filter:grayscale(0%);
}

/* ===== FLOATING META (вместо скучного бейджа) ===== */

.stylist-floating-meta{
    position:absolute;
    right:-40px; /* вынос за край */
    bottom:40px;
}

/* категория как арт */
.stylist-floating-meta .category{
    font-size:32px;
    font-weight:500;
    background:#111;
    color:#fff;
    padding:8px 18px;
    width:max-content;

    transform:rotate(2deg);
}

/* город */
.stylist-floating-meta .location{
    font-size:14px;
    color:#777;
    letter-spacing:1px;
}

/* ===== АДАПТИВ ===== */
@media(max-width:900px){
    .stylist-title h1{
        font-size:60px;
    }

    .price{
        font-size:50px;
    }

    .stylist-bottom{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
    }
}

@media(max-width:600px){
    .stylist-page{
        padding:100px 5%;
    }

    .stylist-title h1{
        font-size:40px;
    }

    .stylist-desc p{
        font-size:18px;
    }
}

/* ===== WORKS EDITORIAL ===== */

.works-section{
    margin-top:160px;
}

/* заголовок как в журнале */
.works-header{
    margin-bottom:80px;
}

.works-header span{
    font-size:12px;
    color:#999;
    letter-spacing:2px;
}

.works-header h2{
    font-size:48px;
    font-weight:500;
}

/* layout */
.works-editorial{
    display:grid;
    grid-template-columns: repeat(6, 1fr);
    gap:15px; /* чуть меньше gap для компактности */
}

/* базово */
.work-item{
    position:relative;
    overflow:hidden;
    height:auto; /* чтобы высота подстраивалась под контент */
}

.work-item img{
    width:100%;
    height:auto; /* ключевое — сохраняем пропорции */
    object-fit:contain; /* НЕ обрезаем изображение */
    filter:grayscale(100%);
    transition:.5s ease;
}

/* hover */
.work-item:hover img{
    filter:grayscale(0%);
    transform:scale(1.05);
}

/* ===== РАЗНЫЕ РАЗМЕРЫ (вот тут магия) ===== */

.work-0{
    grid-column: span 3;
    grid-row: span 2;
}

.work-1{
    grid-column: span 1;
    grid-row: span 1;
}

.work-2{
    grid-column: span 2;
    grid-row: span 1;
}

.work-3{
    grid-column: span 2;
    grid-row: span 2;
}

.work-4{
    grid-column: span 2;
    grid-row: span 1;
}

.work-5{
    grid-column: span 3; /* уменьшили с 3 → 2 */
    grid-row: span 1;
}

/* ===== АДАПТИВ ===== */

@media(max-width:900px){
    .works-editorial{
        grid-template-columns: repeat(2,1fr);
    }

    .work-item{
        grid-column: span 1 !important;
        grid-row: span 1 !important;
    }
}



/* ===== LIGHTBOX ===== */
.lightbox{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.9);
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.lightbox-img{
    max-width:90%;
    max-height:90%;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
}

.close-lightbox{
    position:absolute;
    top:20px;
    right:30px;
    font-size:40px;
    color:#fff;
    cursor:pointer;
    font-weight:;
    user-select:none;
}
</style>

@endsection