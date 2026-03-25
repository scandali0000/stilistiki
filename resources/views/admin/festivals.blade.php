@extends('layouts.app')

@section('content')
<div class="container admin-panel">

    <div class="admin-tabs">
        <button class="tab-btn active" data-tab="orders">Список заказов</button>
        <button class="tab-btn" data-tab="festivals">Список стилистов</button>
        <button class="tab-btn" data-tab="add">Добавление</button>
        <button class="tab-btn" data-tab="edit">Редактирование</button>
    </div>

    <!-- Список заказов -->
    <div class="tab-content active" id="orders">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Стилист</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th>Оплата</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->festival->title ?? 'Удалён' }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $order->total }} ₽</td>
                    <td>{{ $order->payment }}</td>
                    <td>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete">✕</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Список стилистов -->
    <div class="tab-content" id="festivals">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Категория</th>
                    <th>Город</th>
                    <th>Рейтинг</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($festivals as $fest)
                <tr>
                    <td>{{ $fest->title }}</td>
                    <td>{{ $fest->category }}</td>
                    <td>{{ $fest->location }}</td>
                    <td>{{ $fest->price }}</td>
                    <td>
                        <button class="btn-delete" onclick="deleteFestival({{ $fest->id }}, '{{ $fest->title }}')">✕</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Добавление -->
    <div class="tab-content" id="add">
        <form action="{{ route('admin.festivals.store') }}" method="POST" enctype="multipart/form-data" class="form-panel">
            @csrf
            <h2>Добавление специалиста</h2>
            <input type="text" name="title" placeholder="Имя" required>
            <input type="text" name="location" placeholder="Город" required>
            <input type="number" name="price" placeholder="Рейтинг" required>
            <input type="text" name="category" placeholder="Категория" required>
            <textarea name="description" placeholder="Описание" required></textarea>
            <input type="file" name="image">
            <input type="file" name="works[]" multiple>
            <button type="submit" class="btn-save">Сохранить</button>
        </form>
    </div>

    <!-- Редактирование -->
    <div class="tab-content" id="edit">
        <form id="editForm" method="POST" enctype="multipart/form-data" class="form-panel">
            @csrf
            @method('PUT')

            <select id="selectFest">
                <option value="">Выберите стилиста</option>
                @foreach($festivals as $fest)
                <option value="{{ $fest->id }}"
                    data-title="{{ $fest->title }}"
                    data-location="{{ $fest->location }}"
                    data-category="{{ $fest->category }}"
                    data-rating="{{ $fest->price ?? '' }}"
                    data-description="{{ $fest->description ?? '' }}">
                    {{ $fest->title }}
                </option>
                @endforeach
            </select>
            <div id="existingWorks" class="existing-works"></div>
            <input type="text" name="title" placeholder="Имя стилиста" required>
            <input type="text" name="location" placeholder="Локация" required>
            <input type="text" name="category" placeholder="Категория" required>
            <input type="number" name="price" placeholder="Рейтинг">
            <textarea name="description" placeholder="Описание"></textarea>
            <input type="file" name="image">
            <input type="file" name="works[]" multiple>
            <button type="submit" class="btn-save">Обновить</button>
        </form>
    </div>

</div>

<!-- Модальное окно -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <p id="deleteText"></p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete-modal">Удалить</button>
            <button type="button" class="btn-cancel" onclick="closeModal()">Отмена</button>
        </form>
    </div>
</div>

<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            contents.forEach(c => c.classList.remove('active'));
            document.getElementById(tab.dataset.tab).classList.add('active');
        });
    });

    function deleteFestival(id, title) {
        const modal = document.getElementById('deleteModal');
        document.getElementById('deleteText').innerText = `Вы уверены, что хотите удалить "${title}"?`;
        const form = document.getElementById('deleteForm');
        form.action = "{{ url('admin/festivals') }}/" + id;
        modal.style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    const selectFest = document.getElementById('selectFest');
    const editForm = document.getElementById('editForm');



    
    selectFest.addEventListener('change', function() {
    const selected = this.selectedOptions[0];

    if (!selected.value) {
        editForm.removeAttribute('action');
        document.getElementById('existingWorks').innerHTML = '';
        return;
    }

    // action
    editForm.action = "{{ route('admin.festivals.update', ['festival' => 'REPLACE_ID']) }}"
        .replace('REPLACE_ID', selected.value);

    // поля
    editForm.querySelector('[name="title"]').value = selected.dataset.title;
    editForm.querySelector('[name="location"]').value = selected.dataset.location;
    editForm.querySelector('[name="category"]').value = selected.dataset.category;
    editForm.querySelector('[name="price"]').value = selected.dataset.rating;
    editForm.querySelector('[name="description"]').value = selected.dataset.description;

    // ===== ВАЖНО: подгружаем работы =====
    fetch(`/admin/festivals/${selected.value}/works`)
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('existingWorks');
            container.innerHTML = '';

            data.forEach(work => {
                container.innerHTML += `
                    <div class="work-item-admin">
                        <img src="/storage/${work.image}">
                        <label>
                            <input type="checkbox" name="delete_works[]" value="${work.id}">
                            удалить
                        </label>
                    </div>
                `;
            });
        });
});



// ==== Сохраняем активный таб между перезагрузками ====
const tabsContainer = document.querySelector('.admin-tabs');

// Сохраняем tab в localStorage при клике
tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        localStorage.setItem('activeAdminTab', tab.dataset.tab);
    });
});

// При загрузке страницы устанавливаем сохранённый таб
document.addEventListener('DOMContentLoaded', () => {
    const activeTab = localStorage.getItem('activeAdminTab');
    if(activeTab) {
        tabs.forEach(t => t.classList.remove('active'));
        contents.forEach(c => c.classList.remove('active'));

        const tabBtn = document.querySelector(`.tab-btn[data-tab="${activeTab}"]`);
        const tabContent = document.getElementById(activeTab);

        if(tabBtn && tabContent){
            tabBtn.classList.add('active');
            tabContent.classList.add('active');
        }
    }
});
</script>
@endsection