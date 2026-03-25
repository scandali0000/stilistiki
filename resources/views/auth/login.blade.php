@extends('layouts.app')

@section('content')

<section class="login-section">

    <div class="login-image">
        <img src="{{asset('img/I2.jpg')}}" alt="illustration">
        <div class="login-overlay-text">ЛИЧНОСТЬ<br>ФОРМА</div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <h2 >вход</h2>

        <label>email</label>
        <input type="email" name="email" placeholder="Email">

        <label>пароль</label>
        <input type="password" name="password" placeholder="Пароль">

        <button type="submit" class="login-btn">вход →</button>
        <a href="{{ route('registerShow') }}" class="register-link">регистрация</a>
    </form>

</section>

@endsection