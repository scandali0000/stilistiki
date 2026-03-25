@extends('layouts.app')

@section('content')
<div class="container admin-panel">

    <div class="admin-tabs">
        <button class="tab-btn active" data-tab="orders">Список заказов</button>
        <button class="tab-btn" data-tab="add">Добавление</button>
        <button class="tab-btn" data-tab="edit">Редактирование</button>
        <button class="tab-btn" data-tab="delete">Удаление</button>
    </div>

    <!-- Список заказов -->
   <div class="tab-content active" id="orders">

<table class="admin-table">

<thead>
<tr>
<th>Фестиваль</th>
<th>Телефон</th>
<th>Email</th>
<th>Кол-во</th>
<th>Сумма</th>
<th>Оплата</th>
</tr>
</thead>

<tbody>

@foreach($orders as $order)

<tr>
<td>{{ $order->festival }}</td>
<td>{{ $order->phone }}</td>
<td>{{ $order->email }}</td>
<td>{{ $order->quantity }}</td>
<td>{{ $order->total }} ₽</td>
<td>{{ $order->payment }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

    <!-- Добавление -->
    <div class="tab-content" id="add">
        <h2>Добавление</h2>
        <form action="{{ route('festivals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="title" placeholder="название" required>
            <input type="number" name="price" placeholder="стоимость" required>
            <input type="text" name="category" placeholder="категория" required>
            <input type="date" name="date" required>
            <textarea name="description" placeholder="описание" required></textarea>
            <input type="file" name="image">
            <button type="submit">Добавить →</button>
        </form>
    </div>

    <!-- Редактирование -->
    <div class="tab-content" id="edit">
        <h2>Редактирование</h2>
        <p>Выбери запись в списке заказов, чтобы редактировать (можно сделать через JS или отдельную страницу).</p>
    </div>

    <!-- Удаление -->
    <div class="tab-content" id="delete">
        <h2>Удаление</h2>
        <p>Удаляй записи прямо из таблицы или через отдельное действие.</p>
    </div>

</div>

<script>
const tabs = document.querySelectorAll('.tab-btn');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const target = tab.dataset.tab;
        contents.forEach(c => c.classList.remove('active'));
        document.getElementById(target).classList.add('active');
    });
});
</script>
@endsection