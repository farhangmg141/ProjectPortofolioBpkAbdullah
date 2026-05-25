<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Admin — H. Abdullah M.Pd.</title>

  <style>
    :root{
      --orange:#F58220;
      --orange2:#FF9A3D;

      --bg:#0b0f17;
      --bg2:#0f172a;

      --card: rgba(255,255,255,.92);
      --text:#0b1220;
      --muted:#667085;

      --line: rgba(15,23,42,.12);
      --danger:#dc2626;
      --success:#10b981;

      --r-xl: 22px;
      --r-lg: 16px;
      --shadow: 0 22px 60px rgba(0,0,0,.28);
      --shadow2: 0 14px 36px rgba(0,0,0,.18);
      --ease: cubic-bezier(.4,0,.2,1);
    }

    *{ box-sizing:border-box; }
    html,body{ height:100%; }
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
      color: var(--text);
      background:
        radial-gradient(1200px 600px at 18% 18%, rgba(245,130,32,.28), transparent 60%),
        radial-gradient(900px 520px at 86% 26%, rgba(245,130,32,.16), transparent 58%),
        linear-gradient(180deg, var(--bg) 0%, var(--bg2) 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 28px 16px;
    }

    .wrap{
      width: 100%;
      max-width: 980px;
      display:grid;
      grid-template-columns: 1.08fr .92fr;
      gap: 18px;
      align-items: stretch;
    }

    /* Left Branding Panel */
    .brand-panel{
      position:relative;
      border-radius: var(--r-xl);
      overflow:hidden;
      padding: 28px;
      background:
        radial-gradient(900px 500px at 20% 20%, rgba(255,255,255,.14), transparent 60%),
        linear-gradient(135deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.14);
      box-shadow: var(--shadow2);
      color: #fff;
    }

    .brand-top{
      display:flex;
      align-items:center;
      gap: 12px;
      margin-bottom: 18px;
    }

    .logo{
      width: 44px; height: 44px;
      border-radius: 16px;
      background: linear-gradient(135deg, var(--orange), var(--orange2));
      box-shadow: 0 14px 34px rgba(245,130,32,.30);
    }

    .brand-name{
      font-weight: 950;
      letter-spacing: -.3px;
      line-height: 1.15;
    }
    .brand-sub{
      margin-top: 3px;
      color: rgba(255,255,255,.78);
      font-size: 13px;
      font-weight: 700;
    }

    .headline{
      margin: 18px 0 10px;
      font-size: clamp(1.55rem, 2.3vw, 2.05rem);
      font-weight: 950;
      letter-spacing: -0.7px;
      line-height: 1.12;
    }
    .headline span{
      background: linear-gradient(135deg, var(--orange), var(--orange2));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    .desc{
      margin: 0;
      color: rgba(255,255,255,.80);
      line-height: 1.85;
      max-width: 52ch;
      font-size: 14px;
    }

    .points{
      margin-top: 18px;
      display:grid;
      gap: 10px;
    }
    .point{
      display:flex;
      gap: 12px;
      padding: 12px;
      border-radius: 18px;
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.12);
      backdrop-filter: blur(10px);
    }
    .p-ic{
      width: 42px; height: 42px;
      border-radius: 16px;
      display:flex; align-items:center; justify-content:center;
      background: rgba(245,130,32,.14);
      border: 1px solid rgba(245,130,32,.22);
      flex: 0 0 auto;
    }
    .p-ic svg{ width: 20px; height:20px; stroke: var(--orange); stroke-width:2; fill:none; }
    .p-t{ margin:0 0 2px; font-weight: 950; }
    .p-v{ margin:0; color: rgba(255,255,255,.78); font-size: 13.5px; line-height: 1.7; }

    /* Right Login Card */
    .card{
      background: var(--card);
      border: 1px solid rgba(255,255,255,.35);
      backdrop-filter: blur(12px);
      border-radius: var(--r-xl);
      box-shadow: var(--shadow);
      overflow:hidden;
      display:flex;
      flex-direction:column;
    }

    .card-head{
      padding: 24px 24px 14px;
    }
    .card-title{
      margin:0;
      font-weight: 950;
      letter-spacing: -0.6px;
      font-size: 1.35rem;
      color: var(--text);
    }
    .card-sub{
      margin: 6px 0 0;
      color: var(--muted);
      font-size: 14px;
      line-height: 1.7;
    }

    .card-body{
      padding: 16px 24px 24px;
    }

    .status{
      margin-bottom: 14px;
      padding: 10px 12px;
      border-radius: 14px;
      background: rgba(16,185,129,.10);
      border: 1px solid rgba(16,185,129,.22);
      color: #065f46;
      font-size: 13px;
      font-weight: 700;
    }

    .field{ margin-top: 14px; }
    label{
      display:block;
      font-size: 13px;
      font-weight: 900;
      color: #111827;
      margin-bottom: 8px;
    }

    .input{
      width:100%;
      padding: 12px 14px;
      border-radius: 14px;
      border: 1px solid rgba(15,23,42,.14);
      background: #fff;
      outline: none;
      font-size: 14px;
      font-weight: 700;
      transition: border-color .2s var(--ease), box-shadow .2s var(--ease);
    }
    .input:focus{
      border-color: rgba(245,130,32,.60);
      box-shadow: 0 0 0 4px rgba(245,130,32,.16);
    }

    .input-wrap{ position:relative; }
    .toggle{
      position:absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: 0;
      background: transparent;
      cursor: pointer;
      padding: 8px 10px;
      border-radius: 12px;
      color: rgba(15,23,42,.65);
      font-weight: 900;
      transition: background .15s var(--ease);
    }
    .toggle:hover{ background: rgba(15,23,42,.06); }
    .toggle svg{ width:18px;height:18px; stroke: rgba(15,23,42,.65); stroke-width:2; fill:none; }

    .error{
      margin-top: 8px;
      font-size: 12.5px;
      font-weight: 700;
      color: var(--danger);
      line-height: 1.5;
    }

    .row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 12px;
      margin-top: 14px;
      flex-wrap: wrap;
    }

    .remember{
      display:flex;
      align-items:center;
      gap: 10px;
      user-select:none;
      font-size: 13px;
      font-weight: 800;
      color: rgba(15,23,42,.75);
    }
    .remember input{
      width:16px; height:16px;
      accent-color: var(--orange);
    }

    .link{
      font-size: 13px;
      font-weight: 950;
      color: #0b1220;
      text-decoration:none;
      border-bottom: 1px dashed rgba(245,130,32,.55);
    }
    .link:hover{ color: var(--orange); }

    .divider{
      margin: 18px 0;
      height: 1px;
      background: linear-gradient(to right, transparent, rgba(15,23,42,.10), transparent);
    }

    .btn{
      width:100%;
      border:0;
      cursor:pointer;
      padding: 12px 14px;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--orange), var(--orange2));
      color:#141824;
      font-weight: 950;
      letter-spacing: .2px;
      box-shadow: 0 14px 34px rgba(245,130,32,.28);
      transition: transform .10s var(--ease), box-shadow .2s var(--ease);
    }
    .btn:hover{ box-shadow: 0 18px 44px rgba(245,130,32,.34); }
    .btn:active{ transform: translateY(1px); }

    .note{
      margin-top: 12px;
      color: rgba(15,23,42,.55);
      font-size: 12.5px;
      line-height: 1.6;
      text-align:center;
      font-weight: 700;
    }

    /* Responsive */
    @media (max-width: 900px){
      .wrap{ grid-template-columns: 1fr; max-width: 520px; }
      .brand-panel{ order: 2; padding: 20px; }
      .card{ order: 1; }
      body{ padding: 18px 14px; }
    }
  </style>
</head>

<body>
  <main class="wrap">
    <!-- BRAND / INFO -->
    <section class="brand-panel" aria-label="Brand Panel">
      <div class="brand-top">
        <div class="logo" aria-hidden="true"></div>
        <div>
          <div class="brand-name">Portal Resmi H. Abdullah M.Pd.</div>
          <div class="brand-sub">Administrasi • Publikasi • Informasi</div>
        </div>
      </div>

      <h1 class="headline">Login <span>Admin</span> untuk kelola konten resmi</h1>
      <p class="desc">
        Akses ini khusus untuk tim/administrator guna mengelola berita, galeri, dan informasi publik.
        Pastikan akun Anda aman dan tidak dibagikan kepada pihak lain.
      </p>

      <div class="points">
        <div class="point">
          <div class="p-ic" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M12 22s8-4 8-10V6l-8-3-8 3v6c0 6 8 10 8 10z"></path>
              <path d="M8.5 12l2 2 5-5"></path>
            </svg>
          </div>
          <div>
            <p class="p-t">Aman & Terverifikasi</p>
            <p class="p-v">Masuk menggunakan kredensial yang telah disetujui oleh admin.</p>
          </div>
        </div>

        <div class="point">
          <div class="p-ic" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M4 5h16v14H4z"></path>
              <path d="M7 8h10M7 12h10M7 16h7"></path>
            </svg>
          </div>
          <div>
            <p class="p-t">Kelola Berita & Informasi</p>
            <p class="p-v">Publikasikan konten secara rapi dan profesional untuk masyarakat.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- LOGIN CARD -->
    <section class="card" aria-label="Login Form">
      <header class="card-head">
        <h2 class="card-title">Masuk ke Panel Admin</h2>
        <p class="card-sub">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>
      </header>

      <div class="card-body">
        {{-- Session Status --}}
        @if (session('status'))
          <div class="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
          @csrf

          {{-- Email --}}
          <div class="field">
            <label for="email">Email</label>
            <input
              id="email"
              class="input"
              type="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
              autocomplete="username"
              placeholder="admin@domain.com"
            />
            @error('email')
              <div class="error">{{ $message }}</div>
            @enderror
          </div>

          {{-- Password --}}
          <div class="field">
            <label for="password">Kata Sandi</label>
            <div class="input-wrap">
              <input
                id="password"
                class="input"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
              />
              <button class="toggle" type="button" onclick="togglePass()" aria-label="Tampilkan/Sembunyikan password">
                <svg id="eye" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                  <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                </svg>
              </button>
            </div>
            @error('password')
              <div class="error">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <label class="remember" for="remember_me">
              <input id="remember_me" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
              Ingat saya
            </label>

            @if (Route::has('password.request'))
              <a class="link" href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
            @endif
          </div>

          <div class="divider"></div>

          <button class="btn" type="submit">Masuk</button>

          <div class="note">
            Dengan masuk, Anda menyetujui penggunaan sistem untuk pengelolaan dan publikasi informasi resmi.
          </div>
        </form>
      </div>
    </section>
  </main>

  <script>
    function togglePass(){
      const p = document.getElementById('password');
      p.type = (p.type === 'password') ? 'text' : 'password';
    }
  </script>
</body>
</html>
