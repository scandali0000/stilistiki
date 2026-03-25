@extends('layouts.app')

@section('content')

<section class="login-section">

    <div class="login-image">
        <img src="{{asset('img/I2.jpg')}}" alt="illustration">
        <div class="login-overlay-text">ЛИЧНОСТЬ<br>ФОРМА</div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="login-form">
        @csrf
        <h2>регистрация</h2>

        <label>имя</label>
        <input type="text" name="name" placeholder="Имя">

        <label>email</label>
        <input type="email" name="email" placeholder="Email">

        <label>пароль</label>
        <input type="password" name="password" placeholder="Пароль">

        <label>повторите пароль</label>
        <input type="password" name="password_confirmation" placeholder="Пароль">

        <button type="submit" class="login-btn">регистрация →</button>
        <a href="{{ route('loginShow') }}" class="register-link">вход</a>
    </form>

</section>

@endsection