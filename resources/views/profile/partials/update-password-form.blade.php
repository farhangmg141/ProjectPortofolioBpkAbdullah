<section class="profile-password-section">

    <style>
        /* ===== UPDATE PASSWORD FORM ONLY ===== */
        .profile-password-section h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        .profile-password-section p.desc {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .profile-password-form {
            margin-top: 20px;
        }

        .profile-password-form .form-group {
            margin-bottom: 16px;
        }

        .profile-password-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
            color: #333;
        }

        .profile-password-form input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .profile-password-form input:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 0 2px rgba(78,115,223,.15);
        }

        .profile-password-form .error {
            margin-top: 6px;
            font-size: 13px;
            color: #dc3545;
        }

        .password-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
        }

        .btn-password-save {
            padding: 10px 20px;
            background: #4e73df;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-password-save:hover {
            background: #3b5ecf;
        }

        .password-save-message {
            font-size: 14px;
            color: #6c757d;
            display: none;
        }
    </style>

    <header>
        <h2>Update Password</h2>
        <p class="desc">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="POST"
          action="{{ route('password.update') }}"
          class="profile-password-form"
          id="update-password-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Current Password</label>
            <input
                type="password"
                id="current_password"
                name="current_password"
                autocomplete="current-password"
            >
            @error('current_password', 'updatePassword')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
            >
            @error('password', 'updatePassword')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
            >
            @error('password_confirmation', 'updatePassword')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="password-actions">
            <button type="submit" class="btn-password-save">
                Save
            </button>

            @if (session('status') === 'password-updated')
                <span class="password-save-message" id="passwordSaved">
                    Saved.
                </span>
            @endif
        </div>
    </form>

    <script>
        // JS pengganti Alpine.js (auto hide "Saved")
        document.addEventListener('DOMContentLoaded', function () {
            const msg = document.getElementById('passwordSaved');
            if (msg) {
                msg.style.display = 'inline';
                setTimeout(() => {
                    msg.style.display = 'none';
                }, 2000);
            }
        });
    </script>

</section>
