@extends('admin.layouts.app')

@section('title', 'Profile')

@section('css')
<style>
    /* ===============================
       PROFILE PAGE (ADMIN)
    =============================== */

    .profile-page {
        max-width: 1100px;
        margin: 32px auto;
        padding: 0 20px;
    }

    /* Header */
    .profile-header {
        background: #ffffff;
        border-radius: 8px;
        padding: 18px 24px;
        margin-bottom: 28px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .profile-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 600;
        color: #2c3e50;
    }

    /* Card */
    .profile-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 26px;
        margin-bottom: 26px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .profile-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }

    .profile-card-inner {
        max-width: 620px;
    }

    /* Section title */
    .profile-section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 18px;
        color: #444;
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
    }
</style>
@endsection

@section('content')

<div class="profile-page">

    <!-- HEADER -->
    <div class="profile-header">
        <h2>Profile</h2>
    </div>

    <!-- PROFILE INFORMATION -->
    <div class="profile-card">
        <div class="profile-card-inner">
           
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- UPDATE PASSWORD -->
    <div class="profile-card">
        <div class="profile-card-inner">
            
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <!-- DELETE ACCOUNT -->
    <div class="profile-card">
        <div class="profile-card-inner">
           
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>

@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('Admin Profile page loaded');

        // UX kecil: klik card fokus ke input pertama
        document.querySelectorAll('.profile-card').forEach(card => {
            const firstInput = card.querySelector('input');
            if (firstInput) {
                card.addEventListener('click', () => firstInput.focus());
            }
        });
    });
</script>
@endsection
