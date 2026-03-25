@extends('layouts.app')

@section('content')
<section class="cart-page">

    <div class="container">
        <h1 class="cart-title">Корзина</h1>

        @php $totalSum = 0; @endphp

        @if($cartItems->count() > 0)
            <div class="cart-items">
                @foreach($cartItems as $item)
                    {{-- Проверка: есть ли связанный стилист --}}
                    @if(!$item->fest)
                        @continue
                    @endif

                    @php
                        $itemTotal = $item->quantity * $item->fest->price;
                        $totalSum += $itemTotal;
                    @endphp

                    <div class="cart-item">
                        <div class="cart-img-wrapper">
                            <img src="{{ asset('storage/'.$item->fest->image) }}" alt="{{ $item->fest->title }}">
                            <span class="cart-badge">{{ $item->fest->category }}</span>
                        </div>

                        <div class="cart-info">
                            <h3>{{ $item->fest->title }}</h3>
                            <p class="cart-date">Цена за час: <strong>{{ $item->fest->price }} ₽</strong></p>
                            <p class="cart-date">Выберите количество часов</p>
                            <div class="cart-qty">
                                <form action="{{ route('cart.minus',$item->fest_id) }}" method="POST">@csrf<button>-</button></form>
                                <span>{{ $item->quantity }}</span>
                                <form action="{{ route('cart.plus',$item->fest_id) }}" method="POST">@csrf<button>+</button></form>
                            </div>
                        </div>

                        <div class="cart-total-item">
                            <span>{{ $itemTotal }} ₽</span>
                            <form action="{{ route('cart.remove',$item->fest_id) }}" method="POST">@csrf<button class="btn-delete">✕</button></form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($totalSum > 0)
            <div class="cart-checkout">
                <p class="total-sum">Итого: <strong>{{ $totalSum }} ₽</strong></p>

                <form action="{{ route('order.store') }}" method="POST" class="checkout-form">
                    @csrf
                    <input type="text" name="phone" placeholder="Номер телефона" required>
                    <input type="email" name="email" placeholder="Email" required>

                    <div class="payment-methods">
                        <label><input type="radio" name="payment" value="card" checked> Картой</label>
                        <label><input type="radio" name="payment" value="sbp"> СБП</label>
                    </div>

                    <button class="pay-btn">Оплатить</button>
                </form>
            </div>
            @endif

        @else
            <h2 class="empty-cart">Корзина пуста</h2>
        @endif

    </div>

</section>

<style>
    /* ===== СЕКЦИЯ ===== */
    .cart-page { padding: 120px 10% 10px; font-family: 'Segoe UI', sans-serif; }

    .cart-title { font-size: 80px; font-weight: 500; margin-bottom: 60px; line-height: 0.9; position: relative; }
    .cart-title::after { content: attr(data-text); position: absolute; top: 6px; left: 6px; color: #eee; z-index: -1; }

    .cart-items { display: flex; flex-direction: column; gap: 40px; }
    .cart-item { display: flex; gap: 30px; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 30px; }
    .cart-img-wrapper { position: relative; width: 220px; flex-shrink: 0; }
    .cart-img-wrapper img { width: 100%; height: 280px; object-fit: cover; filter: grayscale(100%); transition: .4s ease; }
    .cart-img-wrapper img:hover { filter: grayscale(0%); transform: scale(1.03); }
    .cart-badge { position: absolute; top: 10px; left: 10px; background: #111; color: #fff; padding: 5px 12px; font-size: 12px; font-weight: 500; transform: rotate(2deg); }

    .cart-info { flex: 1; }
    .cart-info h3 { font-size: 28px; font-weight: 500; margin-bottom: 10px; }
    .cart-info .cart-date { font-size: 14px; color: #777; margin-bottom: 15px; }
    .cart-qty { display: flex; align-items: center; gap: 10px; }
    .cart-qty button { width: 30px; height: 30px; border: none; background: #111; color: #fff; font-weight: 700; cursor: pointer; transition: .3s; }
    .cart-qty button:hover { background: #333; }

    .cart-total-item { text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
    .btn-delete { border: none; background: none; font-size: 16px; color: grey; cursor: pointer; transition: .3s; }
    .btn-delete:hover { color: black; background: #777; }

    .cart-checkout { margin-top: 60px; display: flex; flex-direction: column; gap: 20px; }
    .total-sum { font-size: 28px; font-weight: 500; text-align: right; }
    .checkout-form input { width: 100%; padding: 12px 15px; margin-bottom: 15px; border: 1px solid #ccc; font-size: 14px; }
    .payment-methods { display: flex; gap: 20px; margin-bottom: 15px; }
    .payment-methods label { font-size: 14px; }
    .pay-btn { background: #111; color: #fff; font-size: 16px; padding: 14px 30px; border: none; cursor: pointer; transition: .3s; }
    .pay-btn:hover { background: #333; }

    .empty-cart { font-size: 36px; font-weight: 400; text-align: center; margin-top: 100px; }

    @media(max-width:900px){
        .cart-item { flex-direction: column; align-items: flex-start; gap: 20px; }
        .cart-total-item { align-items: flex-start; }
        .cart-title { font-size: 50px; }
    }

    @media(max-width:600px){
        .cart-title { font-size: 36px; }
        .cart-info h3 { font-size: 22px; }
        .cart-info .cart-date { font-size: 13px; }
        .cart-img-wrapper img { height: 200px; }
    }
</style>

@endsection