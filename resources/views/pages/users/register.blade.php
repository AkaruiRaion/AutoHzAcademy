@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <div class="auth_head">
                <a href="{{ route('login') }}">
                    <p class="title tab">Вход</p>
                </a>
                <p class="v__line">|</p>
                <a href="{{ route('register') }}">
                    <p class="title tab active">Регистрация</p>
                </a>
            </div>
            <div class="forms">
                <div class="modalform">
                    <form action="{{ route('reg') }}" class="form" method="post" id="reg">
                        @csrf
                        <div class="form_lab">
                            <label for="fio">Имя и Фамилия</label>
                            <input type="text" name="fio" id="fio" class="inputs" placeholder="Имя и Фамилия">
                        </div>
                        @error('fio')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <div class="form_lab">
                            <label for="email">E-mail (Логин)</label>
                            <input type="text" name="email" id="email" class="inputs" placeholder="E-mail(Login)">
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
                        <div class="form_lab">
                            <label for="reppassword">Повторите пароль</label>
                            <input type="password" name="password_confirmation" id="reppassword" class="inputs"
                                placeholder="Повторите пароль">
                        </div>
                        <input type="submit" value="Зарегестрироваться" class="btn">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
