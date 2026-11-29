@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <div class="admin-container">
        <h1 class="admin-title">Кабінет адміністратора фітнес-клубу</h1>
        <div class="admin-stats-grid">
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $subscriptionsCount }}</div>
                <div class="admin-stat-label">Абонементів у каталозі</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $specialistsCount }}</div>
                <div class="admin-stat-label">Спеціалістів клубу</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $trainingsCount }}</div>
                <div class="admin-stat-label">Записів на тренування</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $usersCount }}</div>
                <div class="admin-stat-label">Зареєстрованих користувачів</div>
            </div>
        </div>
        <div class="admin-card">
            <h2 class="admin-subtitle">Швидке керування системою</h2>
            <div class="admin-actions">
                <a href="{{ route('subscriptions.admin') }}" class="admin-btn">Абонементи</a>
                <a href="{{ route('specialists.index') }}" class="admin-btn">Спеціалісти</a>
                <a href="{{ route('training.index') }}" class="admin-btn">Записи на тренування</a>
                <a href="{{ route('users.index') }}" class="admin-btn-outline">Користувачі та ролі</a>
            </div>
        </div>
    </div>
@endsection
