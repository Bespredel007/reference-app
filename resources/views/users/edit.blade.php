@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
    <h1 class="blog-page-title">Редагування користувача: {{ $user->name }}</h1>
    <div class="blog-card blog-card-single">
        <div class="blog-card-body">
            <form method="POST" action="{{ route('users.update', $user) }}" class="user-edit-form">
                @csrf
                @method('PUT')
                <div class="blog-form-group">
                    <label>Ім'я</label>
                    <input type="text" name="name" class="blog-form-input" value="{{ old('name', $user->name) }}">
                </div>
                <div class="blog-form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="blog-form-input" value="{{ old('email', $user->email) }}">
                </div>
                <div class="blog-form-group">
                    <label>Ролі користувача</label>
                    @foreach ($roles as $role)
                        <label class="role-checkbox-label">
                            <input
                                type="checkbox"
                                name="roles[]"
                                value="{{ $role }}"
                                @checked(in_array($role, old('roles', $selected), true))
                            >
                            {{ $role }}
                        </label>
                    @endforeach
                </div>
                @if ($errors->any())
                    <div class="error-msg">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <div class="actions-container">
                    <button type="submit" class="btn-primary">Зберегти</button>
                    <a href="{{ route('users.index') }}" class="action-link">Скасувати</a>
                </div>
            </form>
        </div>
    </div>
@endsection
