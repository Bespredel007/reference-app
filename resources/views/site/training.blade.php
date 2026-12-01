@extends('layouts.app')

@section('title', 'Запис на тренування')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/training.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
    <div class="training-wrapper">
        <div class="training-card">

            <h1 class="training-title">{{ $clubTitle }}</h1>
            <p class="training-subtitle">Залиште заявку на персональне тренування чи консультування</p>

            @auth
                <form method="POST" action="{{ route('training.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Ім'я користувача:</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control">
                        @error('name')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email:</label>
                        <input type="text" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control">
                        @error('email')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group form-group--last">
                        <label for="message" class="form-label">Текст повідомлення:</label>
                        <textarea id="message" name="message" rows="4" class="form-control">{{ old('message') }}</textarea>
                        @error('message')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date" class="form-label">Дата тренування:</label>
                        <input type="date" id="date" name="date" value="{{ old('date') }}" class="form-control">
                        @error('date')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group form-group--last">
                        <label for="time" class="form-label">Час тренування:</label>
                        <input type="time" id="time" name="time" value="{{ old('time') }}" class="form-control">
                        @error('time')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-submit">
                        Надіслати заявку
                    </button>
                </form>
            @else
                <div class="admin-alert">
                    <p style="margin-bottom: 15px;">Щоб записатися на тренування, потрібно увійти в обліковий запис.</p>
                    <div class="admin-actions" style="margin-top: 0;">
                        <a href="{{ route('login') }}" class="admin-btn">Увійти</a>
                        <a href="{{ route('register') }}" class="admin-btn-outline">Зареєструватися</a>
                    </div>
                </div>
            @endauth

        </div>
    </div>
@endsection
