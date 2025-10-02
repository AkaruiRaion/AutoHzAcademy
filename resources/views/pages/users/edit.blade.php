@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Изменение роли</h3>
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="form">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="role">Роль</label>
                    <select name="role" id="role">
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Пользователь</option>
                        <option value="teacher" {{ $user->role == 'teacher' ? 'selected' : '' }}>Преподаватель</option>
                        <option value="moderator" {{ $user->role == 'moderator' ? 'selected' : '' }}>Модератор</option>
                    </select>
                </div>
                @error('role')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_btns">
                    <a href="{{ route('admin.users') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
