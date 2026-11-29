@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <div class="admin-container">
        <h1 class="admin-title">Кабінет тренера</h1>
        <div class="admin-stats-grid">
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $ownSubscriptions->count() }}</div>
                <div class="admin-stat-label">Мої програми / абонементи</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value">{{ $trainingsCount }}</div>
                <div class="admin-stat-label">Усього записів на тренування</div>
            </div>
        </div>
        <div class="admin-card">
            <h2 class="admin-subtitle">Мої абонементи для редагування</h2>
            @if ($ownSubscriptions->isEmpty())
                <p class="admin-muted">За вами ще не закріплено жодного абонемента.</p>
            @else
                <table class="admin-table">
                    <thead>
                    <tr>
                        <th>Назва</th>
                        <th>Ціна</th>
                        <th>Дії</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($ownSubscriptions as $subscription)
                        <tr>
                            <td>{{ $subscription->name ?? $subscription->title }}</td>
                            <td>{{ $subscription->price }} грн</td>
                            <td>
                                <a href="{{ route('subscriptions.edit', $subscription) }}" class="admin-btn-outline">Редагувати</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
            <div class="admin-actions">
                <a href="{{ route('subscriptions.admin') }}" class="admin-btn">Усі абонементи (панель)</a>
                <a href="{{ route('training.index') }}" class="admin-btn-outline">Переглянути тренування</a>
            </div>
        </div>
    </div>
@endsection
