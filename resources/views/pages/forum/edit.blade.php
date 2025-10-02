@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Редактирование обсуждения</h3>
            <form action="{{ route('forum.update') }}" method="POST" class="form" enctype="multipart/form-data">
                @csrf
                <div class="form_lab">
                    <label for="title">Заголовок</label>
                    <input type="text" class="inputs" name="title" placeholder="Название" value="{{ old('title') }}">
                </div>
                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="image[]">Изображения</label>
                    <input type="file" name="image[]" multiple class="inputs" class="img__input">
                    @error('image[]')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab trix_input">
                    <label>Контент</label>
                    <input id="content" type="hidden" name="content" value="{{ old('content') }}">
                    <trix-editor input="content" class="trix-content"></trix-editor>
                    @error('content')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_btns">
                    <a href="{{ route('forum.index') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
