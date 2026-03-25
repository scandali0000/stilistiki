@extends('layouts.app')

@section('content')
<section class="hero">

    <div class="hero-main">

        <h1 data-text="СТИЛЬ — ЭТО ЯЗЫК">
            СТИЛЬ —<br>
            ЭТО ЯЗЫК
        </h1>


    </div>

    <div class="hero-image">
        <img src="{{ asset('img/I6.jpg') }}">
    </div>

    <div class="hero-overlay-text">
        ЛИЧНОСТЬ<br>ФОРМА
    </div>

</section>

<section>
    <div class="hero-meta">
        <p>ты не одеваешься — ты высказываешься.</p>
        <a href="{{ route('catalog') }}">найти стилиста →</a>
    </div>
</section>

<section class="manifest">

    <p>
        мы не про подбор одежды.
        мы про трансформацию.
        про ощущение себя в новом теле, в новой форме, в новом взгляде.
    </p>

</section>

<section class="split">

    <div class="split-left">
        <h2>стилисты</h2>
    </div>

    <div class="split-right">

        @foreach($fests as $fest)
        <div class="stylist-line">

            <span class="name">{{ $fest->title }}</span>
            <span class="meta">{{ $fest->category }} / {{ $fest->location }}</span>

            <a href="{{ route('show', $fest) }}">смотреть</a>

            <!-- скрытое изображение -->
            <img
                class="hover-img"
                src="{{ $fest->image ? asset('storage/' . $fest->image) : asset('img/default.jpg') }}">

        </div>
        @endforeach

    </div>

</section>

<section class="accordion-section">

    <div class="accordion-item active">
        <div class="accordion-head">
            <span>01</span>
            <h3>это не подбор одежды</h3>
        </div>
        <div class="accordion-body">
            <p>
                это процесс, в котором ты начинаешь видеть себя иначе.
                одежда — лишь инструмент.
            </p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-head">
            <span>02</span>
            <h3>мы не для всех</h3>
        </div>
        <div class="accordion-body">
            <p>
                если ты ищешь просто “что сейчас в моде” — это не сюда.
            </p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-head">
            <span>03</span>
            <h3>стиль — это позиция</h3>
        </div>
        <div class="accordion-body">
            <p>
                ты транслируешь себя раньше, чем открываешь рот.
            </p>
        </div>
    </div>

</section>
<!-- ================= STYLISH IMAGE SLIDER ================= -->
<section class="image-slider-section">
    <h2 class="slider-title">работы наших стилистов</h2>
    <div class="image-slider" id="imageSlider">
        <div class="slide"><img src="{{ asset('img/AV1.jpg') }}" alt="Работа 1"></div>
        <div class="slide"><img src="{{ asset('img/IS1.jpg') }}" alt="Работа 2"></div>
        <div class="slide"><img src="{{ asset('img/ML1.jpg') }}" alt="Работа 3"></div>
        <div class="slide"><img src="{{ asset('img/AV2.jpg') }}" alt="Работа 4"></div>
        <div class="slide"><img src="{{ asset('img/IS2.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/ML2.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/AV3.jpg') }}" alt="Работа 4"></div>
        <div class="slide"><img src="{{ asset('img/IS3.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/ML3.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/AV4.jpg') }}" alt="Работа 4"></div>
        <div class="slide"><img src="{{ asset('img/IS4.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/ML4.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/AV5.jpg') }}" alt="Работа 4"></div>
        <div class="slide"><img src="{{ asset('img/IS5.jpg') }}" alt="Работа 5"></div>
        <div class="slide"><img src="{{ asset('img/ML5.jpg') }}" alt="Работа 5"></div>
    </div>
    <div class="slider-controls">
        <button id="prevSlide">&larr;</button>
        <button id="nextSlide">&rarr;</button>
    </div>
</section>



@endsection