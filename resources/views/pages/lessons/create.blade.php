@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Добавление темы</h3>
            <form action="{{ route('lessons.store', $course->id) }}" method="POST" class="form" name="add"
                enctype="multipart/form-data">
                @csrf
                <div class="form_lab">
                    <label for="name">Название</label>
                    <input type="text" class="inputs" name="name" placeholder="Название" value="{{ old('name') }}">
                </div>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="description">Описание</label>
                    <textarea name="description">{{ old('description') }}</textarea>
                </div>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
                {{-- <div class="form_lab">
                    <label for="image[]">Изображения</label>
                    <input type="file" name="image[]" multiple class="inputs" class="img__input">
                    @error('image[]')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div> --}}
                <div class="form_lab trix_input">
                    <label>Контент</label>
                    <input id="content" type="hidden" name="content" value="{{ old('content') }}">
                    <trix-editor input="content" class="trix-content"></trix-editor>
                    @error('content')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_btns">
                    <a href="{{ route('lessons.index', $course->id) }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
