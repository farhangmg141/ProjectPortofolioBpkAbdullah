<section class="profile-delete-section">

    <style>
        /* ===== DELETE ACCOUNT ===== */
        .profile-delete-section h2 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .profile-delete-section p.desc {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .btn-delete {
            padding: 10px 20px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        /* ===== MODAL ===== */
        .delete-modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .delete-modal.active {
            display: flex;
        }

        .delete-modal-content {
            background: #fff;
            width: 100%;
            max-width: 450px;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 8px 20px rgba(0,0,0,.2);
        }

        .delete-modal-content h3 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .delete-modal-content p {
            font-size: 14px;
            color: #666;
            margin-bottom: 16px;
        }

        .delete-modal-content input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .delete-modal-content input:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 0 2px rgba(220,53,69,.15);
        }

        .delete-modal-content .error {
            margin-top: 6px;
            font-size: 13px;
            color: #dc3545;
        }

        .delete-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            padding: 8px 16px;
            background: #6c757d;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }
    </style>

    <header>
        <h2>Delete Account</h2>
        <p class="desc">
            Once your account is deleted, all of its resources and data will be permanently deleted.
            Before deleting your account, please download any data or information that you wish to retain.
        </p>
    </header>

    <button class="btn-delete" id="openDeleteModal">
        Delete Account
    </button>

    <!-- MODAL -->
    <div class="delete-modal" id="deleteModal">
        <div class="delete-modal-content">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <h3>Are you sure you want to delete your account?</h3>
                <p>
                    This action cannot be undone. Please enter your password to confirm.
                </p>

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required
                >

                @error('password', 'userDeletion')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="delete-modal-actions">
                    <button type="button" class="btn-cancel" id="closeDeleteModal">
                        Cancel
                    </button>

                    <button type="submit" class="btn-delete">
                        Delete Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const openBtn = document.getElementById('openDeleteModal');
        const closeBtn = document.getElementById('closeDeleteModal');
        const modal = document.getElementById('deleteModal');

        openBtn.addEventListener('click', () => {
            modal.classList.add('active');
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.remove('active');
        });

        // Tutup modal kalau klik area luar
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    </script>

</section>
