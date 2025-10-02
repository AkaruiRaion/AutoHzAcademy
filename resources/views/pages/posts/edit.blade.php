@extends('layout.app')

@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Добавление новости</h3>
            <form action="{{ route('posts.update', $post->id) }}" class="form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="title">Заголовок</label>
                    <input type="text" class="inputs" name="title" placeholder="Заголовок"
                        value="{{ old('title', $post->title) }}">
                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="subtitle">Подзаголовок</label>
                    <input type="text" class="inputs" name="subtitle" placeholder="Подзаголовок"
                        value="{{ old('subtitle', $post->subtitle) }}">
                    @error('subtitle')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="publish_date">Дата</label>
                    <input type="date" name="publish_date" class="inputs"
                        value="{{ old('publish_date', $post->publish_date) }}">
                    @error('publish_date')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="image">Обложка новости</label>
                    <input type="file" name="image" class="inputs" class="img__input">
                    @error('image')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab trix_input">
                    <label>Контент</label>
                    <input id="content" type="hidden" name="content" value="{{ old('content', $post->content) }}">
                    <trix-editor input="content" class="trix-content"></trix-editor>
                    @error('content')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_btns">
                    <a href="{{ route('admin.posts') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
