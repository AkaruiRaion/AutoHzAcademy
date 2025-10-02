@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">

            <h3>Отзыв на курс</h3>
            <form action="{{ route('raiting.store', $course_id) }}" method="POST" class="form">
                @csrf
                <div class="form_lab">
                    <label for="rating">Рейтинг</label>
                    <div class="rating">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}"
                                {{ old('rating') == $i ? 'checked' : '' }}>
                            <label for="star{{ $i }}">★</label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="comment">Комментарий</label>
                    <textarea name="comment" id="comment">{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_btns">
                    <a href="{{ route('profile') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
