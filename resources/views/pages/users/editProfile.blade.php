@extends('layout.app')
@section('content')
    <div class="form_page container px-120">
        <div class="form_item">
            <h3>Редактирование профиля</h3>
            <form action="{{ route('profile.update') }}" class="form" method="POST" name="editProfile"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="fio">Никнейм</label>
                    <input type="text" name="fio" id="fio" class="inputs" value="{{ auth()->user()->fio }}"
                        placeholder="ФИО">
                </div>
                @error('fio')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="image">Изображение</label>
                    <input type="file" class="inputs" name="image">
                </div>
                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_btns">
                    <a href="{{ route('profile') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Редактировать" name="editProfile">
                </div>
            </form>
        </div>
    </div>
@endsection
