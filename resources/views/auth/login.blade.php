@extends('layouts.app')

@section('title', 'دخول — يومي')
@section('body-class', 'is-auth')

@section('bare')
    <main class="auth">
        <section class="auth-card card">
            <img class="auth-mark" src="{{ asset('brand/mark.svg') }}" alt="" width="64" height="64">
            <h1 class="auth-title">{{ $brand['name'] }}</h1>
            <p class="auth-sub">نظّم يومك، تاسكاتك، وروتينك — في مكان واحد.</p>

            @if ($errors->any())
                <div class="flash is-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="auth-form">
                @csrf
                <label class="field">
                    <span class="field-label">الإيميل</span>
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr">
                </label>
                <label class="field">
                    <span class="field-label">الباسورد</span>
                    <input class="input" type="password" name="password" required autocomplete="current-password" dir="ltr">
                </label>
                <label class="remember">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span>افتكرني على الجهاز ده</span>
                </label>
                <button class="btn btn-primary btn-block" type="submit">دخول</button>
            </form>
        </section>
        <p class="auth-foot">{{ $brand['latin'] }}</p>
    </main>
@endsection
