@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Блокировка пользователя</h3>
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="form">
                @csrf
                @method('DELETE')
                <p>Вы уверены что хотите заблокировать пользователя "<span>{{ $user->fio }}</span>" ?</p>
                <div class="btns">
                    <a class="btn active" href="{{ route('admin.users') }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
