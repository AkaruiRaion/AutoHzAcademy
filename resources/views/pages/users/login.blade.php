@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <div class="auth_head">
                <a href="{{ route('login') }}">
                    <p class="title active">Вход</p>
                </a>
                <p class="v__line">|</p>
                <a href="{{ route('register') }}">
                    <p class="title">Регистрация</p>
                </a>
            </div>
            <div class="forms">
                <div class="modalform active">
                    <form action="{{ route('log') }}" class="form" method="post" id="auth">
                        @csrf
                        <div class="form_lab">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" id="email" class="inputs" placeholder="E-mail">
                        </div>
                        @error('email')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <div class="form_lab">
                            <label for="password">Пароль</label>
                            <input type="password" name="password" id="password" class="inputs" placeholder="Пароль">
                        </div>
                        @error('password')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <input type="submit" value="Войти" class="btn">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
