@extends('admin.layouts.app')

@section('title', 'Tambah User')

@section('content')

<style>
    .user-card {
        max-width: 700px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .user-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eee;
        font-weight: 600;
        font-size: 18px;
        background: #f8f9fa;
        border-radius: 10px 10px 0 0;
    }

    .user-card-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
    }

    .form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 0 2px rgba(78,115,223,.15);
    }

    .form-group .error {
        margin-top: 6px;
        font-size: 13px;
        color: #dc3545;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
    }

    .btn-custom {
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary-custom {
        background: #6c757d;
        color: #fff;
    }

    .btn-secondary-custom:hover {
        background: #5a6268;
    }

    .btn-primary-custom {
        background: #4e73df;
        color: #fff;
    }

    .btn-primary-custom:hover {
        background: #3b5ecf;
    }
</style>

<div class="user-card">
    <div class="user-card-header">
        Tambah User
    </div>

    <div class="user-card-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                >
            </div>

            <div class="form-actions">
                <!-- <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-secondary-custom">
                    Kembali
                </a> -->

                <button type="submit" class="btn-custom btn-primary-custom">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
