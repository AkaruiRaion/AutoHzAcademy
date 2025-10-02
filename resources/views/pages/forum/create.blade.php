@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Создать обсуждение</h3>
            <form action="{{ route('forum.store') }}" method="POST" class="form" enctype="multipart/form-data">
                @csrf
                <div class="form_lab">
                    <label for="title">Заголовок</label>
                    <input type="text" class="inputs" name="title" placeholder="Название" value="{{ old('title') }}">
                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="topic_id">Категория</label>
                    <select name="topic_id" id="">
                        <option value="">Все</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" {{ request('topic_id') == $topic->id ? 'selected' : '' }}>
                                {{ $topic->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('topic_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="image">Изображение</label>
                    <input type="file" name="image" class="inputs" class="img__input">
                    @error('image')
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
