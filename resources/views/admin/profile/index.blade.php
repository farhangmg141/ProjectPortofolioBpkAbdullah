@extends('admin.layouts.app')

@section('content')
<div style="max-width:600px; margin:auto">

<h2>👤 Profil Admin</h2>

@if(!$user)
    <div style="color:red">
        User belum login
    </div>
@else
    <div style="border:1px solid #ddd; padding:20px; border-radius:8px">

        <div style="margin-bottom:12px">
            <strong>Nama</strong><br>
            {{ $user->name }}
        </div>

        <div style="margin-bottom:12px">
            <strong>Email</strong><br>
            {{ $user->email }}
        </div>

        <div style="margin-bottom:12px">
            <strong>Terdaftar Sejak</strong><br>
            {{ $user->created_at->format('d M Y') }}
        </div>

    </div>
@endif

</div>
@endsection
