@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Изменение курса</h3>
            <form action="{{ route('courses.update', $course->id) }}" method="POST" class="form" name="add"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="name">Название</label>
                    <input type="text" class="inputs" name="name" placeholder="Название"
                        value="{{ old('name') ?? $course->name }}">
                </div>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="about1">О курсе</label>
                    <textarea name="about1">{{ old('about1') ?? $course->about1 }}</textarea>
                </div>
                @error('about1')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="about2">Вы узнаете</label>
                    <textarea name="about2">{{ old('about2') ?? $course->about2 }}</textarea>
                </div>
                @error('about2')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="about3">Кому подойдет</label>
                    <textarea name="about3">{{ old('about3') ?? $course->about3 }}</textarea>
                </div>
                @error('about3')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="category_id">Категория</label>
                    <select name="category_id" id="category_id">
                        <option value="">Выберите категорию</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $course->category->id == $category->id ? 'selected' : '' }}>{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_lab">
                    <label for="image">Изображение</label>
                    <input type="file" name="image" class="inputs" class="img__input">
                </div>
                <div class="form_btns">
                    <a href="{{ route('admin') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
