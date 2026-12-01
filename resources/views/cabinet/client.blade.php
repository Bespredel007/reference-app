@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <div class="admin-container">
        <h1 class="admin-title">Особистий кабінет клієнта</h1>

        @if (session('status'))
            <div class="admin-alert cabinet-alert">{{ session('status') }}</div>
        @endif

        <div class="admin-card cabinet-card--centered">
            <h2 class="admin-subtitle">Вітаємо, {{ $user->name }}!</h2>
            <p class="cabinet-text cabinet-text--large-gap">
                Роль: <span class="admin-badge">{{ $user->getRoleNames()->first() ?? 'client' }}</span> |
                Гаманець: <strong>{{ number_format($user->balance ?? 0, 2) }} грн</strong>
            </p>

            <div class="admin-actions cabinet-actions--centered">
                <a href="{{ route('subscriptions.index') }}" class="admin-btn-outline">Усі абонементи ({{ $subscriptionsCount }})</a>
                <a href="{{ route('training.index') }}" class="admin-btn-outline">Записатися на тренування</a>
            </div>
        </div>
    </div>
@endsection
