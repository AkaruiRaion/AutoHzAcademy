@extends('layout.app')

@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Удаление новости</h3>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="form" >
                @csrf
                @method('DELETE')
                <div class="form_lab">
                    <p>Вы уверены, что хотите удалить новость "<span>{{ $post->title }}</span>" ?</p>
                </div>
                <div class="form_btns">
                    <a class="btn active" href="{{ route('admin.posts') }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
