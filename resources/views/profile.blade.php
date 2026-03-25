@extends('layouts.app')

@section('content')
<section class="profile-page container">

    <!-- Блок пользователя -->
    <div class="profile-header">
        <div class="profile-avatar">
           
        </div>
        <div class="profile-info">
            <h1>{{ $user->name }}</h1>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <!-- Мои записи -->
    <h2 class="section-title">Мои записи к стилистам</h2>

    @if($orders->count())
    <div class="services-grid">
        @foreach($orders as $order)
            @if($order->festival)
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ $order->festival->image ? asset('storage/'.$order->festival->image) : asset('img/default.jpg') }}" alt="{{ $order->festival->title }}">
                    <span class="service-category">{{ $order->festival->category }}</span>
                </div>
                <div class="service-info">
                    <h3>{{ $order->festival->title }}</h3>
                    <div class="service-meta">
                        <span>Часов: {{ $order->quantity }}</span>
                        <span>Сумма: {{ $order->total }} ₽</span>
                        <span>Оплата: {{ ucfirst($order->payment) }}</span>
                    </div>
                    <a href="{{ route('show',$order->festival) }}" class="service-btn">Подробнее →</a>
                </div>
            </div>
            @endif
        @endforeach
    </div>
    @else
        <p class="empty-text">Вы пока не записаны к стилистам</p>
    @endif

</section>

<style>
/* === ОБЩЕЕ === */
.profile-page{
    padding:100px 8% 80px;
    font-family:'Segoe UI', sans-serif;
}

/* заголовок раздела */
.section-title{
    font-size:50px;
    font-weight:500;
    margin:60px 0 40px;
}

/* === Блок пользователя === */
.profile-header{
    display:flex;
    align-items:center;
    gap:30px;
    margin-bottom:80px;
}

.profile-avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:#111;
    color:#fff;
    font-size:48px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.profile-info h1{
    font-size:32px;
    font-weight:600;
}

.profile-info p{
    font-size:16px;
    color:#555;
}

/* === GRID ЗАПИСЕЙ === */
.services-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}

/* === КАРТОЧКА СТИЛИСТА === */
.service-card{
width: 350px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,0.05);
    background:#fff;
    display:flex;
    flex-direction:column;
    transition:.5s;
}

.service-card:hover{
    transform:translateY(-5px);
    box-shadow:0 30px 60px rgba(0,0,0,0.12);
}

/* фото */
.service-image{
    position:relative;
    flex:1;
    overflow:hidden;
    height:220px;
}

.service-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.5s;
}

.service-card:hover .service-image img{
    transform:scale(1.05);
}

/* категория */
.service-category{
    position:absolute;
    top:12px;
    left:12px;
    background:#111;
    color:#fff;
    padding:6px 14px;
    font-size:12px;
    font-weight:500;
    transform:rotate(2deg);
}

/* инфо */
.service-info{
    padding:18px 20px;
    display:flex;
    flex-direction:column;
    gap:8px;
}

.service-info h3{
    font-size:20px;
    font-weight:600;
}

.service-meta{
    font-size:13px;
    color:#555;
    display:flex;
    justify-content:space-between;
}

/* кнопка */
.service-btn{
    font-size:14px;
    font-weight:500;
    color:#111;
    text-decoration:none;
    margin-top:10px;
    position:relative;
}

.service-btn::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-2px;
    width:0;
    height:1px;
    background:#111;
    transition:.3s;
}

.service-btn:hover::after{
    width:100%;
}

/* пустая запись */
.empty-text{
    font-size:28px;
    text-align:center;
    margin-top:60px;
}

/* адаптив */
@media(max-width:900px){
    .profile-header{
        flex-direction:column;
        align-items:center;
        gap:20px;
    }
}
@media(max-width:600px){
    .section-title{
        font-size:36px;
    }
    .profile-info h1{
        font-size:28px;
    }
}
</style>

@endsection