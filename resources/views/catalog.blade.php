@extends('layouts.app')

@section('content')

<section class="category-filter container">
    <h2>Выберите категорию</h2>
    <div class="categories-wrapper">
        <div class="categories-scroll">
            <a href="{{ route('catalog') }}" class="category-btn {{ request()->get('category') ? '' : 'active' }}">Все</a>
            @foreach($categories as $category)
                <a href="{{ route('catalog', ['category' => $category]) }}"
                   class="category-btn {{ request()->get('category') == $category ? 'active' : '' }}">
                   {{ $category }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="stylists container">
    <div class="stylists-grid">
        @forelse($fests as $fest)
        <div class="stylist-card">
            <div class="img-wrapper">
                <img src="{{ $fest->image ? asset('storage/' . $fest->image) : asset('img/default.jpg') }}" alt="{{ $fest->title }}">
            </div>
            <div class="stylist-overlay">
                <h3>{{ $fest->title }}</h3>
                <p class="category">{{ $fest->category }}</p>
                <p class="location">{{ $fest->location }}</p>
                <p class="rating">Цена:{{ (int) $fest->price }}/час</p>
                <a href="{{ route('show', $fest) }}" class="details-btn">подробнее</a>
            </div>
        </div>
        @empty
            <p>Стилисты не найдены.</p>
        @endforelse
    </div>
</section>

<style>
.container {
    max-width: 1250px;
    margin: 0 auto;
    padding: 40px 20px 20px 30px;
}

.category-filter h2 {

    font-size: 2rem;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

.categories-wrapper {
    overflow-x: auto;
}

.categories-scroll {
    display: flex;
    gap: 1rem;
}

.category-btn {
    padding: 5px 5px;
    background: #fff;
    border: 1px solid #000;
    text-decoration: none;
display: flex;
text-align: center;
    color: #000;
    transition: all 0.3s;

}

.category-btn.active,
.category-btn:hover {
    background: #000;
    color: #fff;
}

.stylists-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
    margin-top: 10px;
}

.stylist-card {
    position: relative;
    overflow: hidden;

    cursor: pointer;
    background: #000;
    color: #fff;
    display: flex;
    flex-direction: column;
    transition: transform 0.4s ease;
}

.stylist-card:hover {
    transform: scale(1.03);
}

.img-wrapper {
    overflow: hidden;
    height: 450px;
}

.img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: grayscale(100%);
    transition: filter 0.3s ease, transform 0.5s ease;
}

.stylist-card:hover img {
    filter: grayscale(0%);
    transform: scale(1.1);
}

.stylist-overlay {
    position: absolute;
    bottom: 0;
    background: rgba(0, 0, 0, 0.49);
    width: 100%;
    padding: 1.5rem;
    text-align: left;
    transform: translateY(100%);
    transition: transform 0.4s ease;
}

.stylist-card:hover .stylist-overlay {
    transform: translateY(0);
}

.stylist-overlay h3 {

    font-size: 25px;
    margin: 0.2rem 0;
    letter-spacing: 1px;
}

.stylist-overlay p {
    font-size: 0.9rem;
    margin: 0.2rem 0;
    color: #fff;
}

.details-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 5px 25px;
    border: 1px solid #fff;
    color: #fff;

text-decoration: none;
    transition: 0.3s;
}

.details-btn:hover {
    background: #fff;
    color: #000;
}
</style>

@endsection