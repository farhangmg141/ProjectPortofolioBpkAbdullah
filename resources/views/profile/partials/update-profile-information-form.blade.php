<section class="profile-info-section">

    <style>
        /* ===== PROFILE INFO FORM ONLY ===== */
        .profile-info-section h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        .profile-info-section p.desc {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .profile-info-form {
            margin-top: 20px;
        }

        .profile-info-form .form-group {
            margin-bottom: 16px;
        }

        .profile-info-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
            color: #333;
        }

        .profile-info-form input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .profile-info-form input:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 0 2px rgba(78,115,223,.15);
        }

        .profile-info-form .error {
            margin-top: 6px;
            font-size: 13px;
            color: #dc3545;
        }

        .verify-box {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 6px;
            margin-top: 12px;
            font-size: 14px;
        }

        .verify-box button {
            background: none;
            border: none;
            color: #4e73df;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
        }

        .verify-success {
            margin-top: 10px;
            color: #198754;
            font-size: 14px;
            font-weight: 600;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
        }

        .btn-save {
            padding: 10px 20px;
            background: #4e73df;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #3b5ecf;
        }

        .save-message {
            font-size: 14px;
            color: #6c757d;
            display: none;
        }
    </style>

    <header>
        <h2>Profile Information</h2>
        <p class="desc">
            Update your account's profile information and email address.
        </p>
    </header>

    <!-- Resend verification -->
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Update profile -->
    <form method="POST"
          action="{{ route('profile.update') }}"
          class="profile-info-form"
          id="profile-info-form">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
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
                value="{{ old('email', $user->email) }}"
                required
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verify-box">
                    <p>
                        Your email address is unverified.
                        <button type="submit" form="send-verification">
                            Click here to re-send the verification email
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <div class="verify-success">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Save</button>

            @if (session('status') === 'profile-updated')
                <span class="save-message" id="saveMessage">Saved.</span>
            @endif
        </div>
    </form>

    <script>
        // Ganti Alpine.js (auto hide "Saved")
        document.addEventListener('DOMContentLoaded', function () {
            const msg = document.getElementById('saveMessage');
            if (msg) {
                msg.style.display = 'inline';
                setTimeout(() => {
                    msg.style.display = 'none';
                }, 2000);
            }
        });
    </script>

</section>
