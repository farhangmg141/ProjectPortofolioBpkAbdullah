<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
  
    :root {
        --sidebar-bg: #0f172a;       
        --sidebar-width: 260px;
        --text-color: #94a3b8;      
        --text-hover: #ffffff;
        --active-bg: #2563eb;     
        --active-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        --hover-bg: rgba(255, 255, 255, 0.05);
        --danger-color: #ef4444;
    }

    .admin-sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background-color: var(--sidebar-bg);
        color: var(--text-color);
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        font-family: 'Inter', sans-serif;
        box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    /* --- Header / Logo --- */
    .sidebar-header {
        height: 80px;
        display: flex;
        align-items: center;
        padding: 0 24px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        margin-bottom: 10px;
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
    }

    .logo-text {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.5px;
    }

    .logo-text span {
        color: #3b82f6;
    }

    /* --- Menu List --- */
    .sidebar-menu {
        list-style: none;
        padding: 10px 16px;
        margin: 0;
        flex: 1;
        overflow-y: auto;
    }

    .menu-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        margin: 20px 0 10px 10px;
        font-weight: 600;
    }

    .sidebar-menu li {
        margin-bottom: 6px;
    }

    .sidebar-menu li a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        color: var(--text-color);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-radius: 12px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .sidebar-menu .icon {
        width: 20px;
        text-align: center;
        font-size: 16px;
        transition: transform 0.2s;
    }

    /* Hover State */
    .sidebar-menu li a:hover {
        background: var(--hover-bg);
        color: var(--text-hover);
        transform: translateX(4px);
    }

    .sidebar-menu li a:hover .icon {
        transform: scale(1.1);
        color: #60a5fa;
    }

    /* Active State (Kunci Tampilan Bagus) */
    .sidebar-menu li.active a {
        background: var(--active-bg);
        color: #ffffff;
        box-shadow: var(--active-shadow);
        font-weight: 600;
    }

    .sidebar-menu li.active a .icon {
        color: #fff;
    }

    /* --- Footer / Logout --- */
    .sidebar-footer {
        padding: 24px;
        border-top: 1px solid rgba(255,255,255,0.05);
        background: rgba(0,0,0,0.1);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        background: #334155;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }

    .user-details h4 {
        margin: 0;
        font-size: 14px;
        color: white;
    }
    
    .user-details span {
        font-size: 11px;
        color: #64748b;
    }

    .logout-btn {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(239, 68, 68, 0.3);
        background: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .logout-btn:hover {
        background: var(--danger-color);
        color: white;
        border-color: var(--danger-color);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }
</style>

<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="#" class="logo-container">
            <div class="logo-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="logo-text">Admin<span>Panel</span></div>
        </a>
    </div>

    <ul class="sidebar-menu">
        <div class="menu-label">Main Menu</div>

        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <span class="icon"><i class="fas fa-home"></i></span>
                <span>Dashboard</span>
            </a>
        </li>

        <div class="menu-label">Content Management</div>

        <li class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <a href="{{ route('admin.berita.index') }}">
                <span class="icon"><i class="fas fa-newspaper"></i></span>
                <span>Berita</span>
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
            <a href="{{ route('admin.galeri.index') }}">
                <span class="icon"><i class="fas fa-images"></i></span>
                <span>Galeri</span>
            </a>
        </li>
     
        <li class="{{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
  <a href="{{ route('admin.pesan.index') }}">
    <span class="icon"><i class="fas fa-inbox"></i></span>
    <span>Pesan Masuk</span>
  </a>
</li>



        <div class="menu-label">Settings</div>

        <li class="{{ request()->routeIs('profile.edit.*') ? 'active' : '' }}">
            <a href="{{ route('profile.edit') }}">
                <span class="icon"><i class="fas fa-user-cog"></i></span>
                <span>Profil Akun</span>
            </a>
        </li>
        
        <li class="{{ request()->routeIs('register.*') ? 'active' : '' }}">
            <a href="{{ route('register') }}">
                <span class="icon"><i class="fas fa-user-cog"></i></span>
                <span>Tambah Akun</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
                <h4>{{ auth()->user()->name }}</h4>
                <span>{{ auth()->user()->email}}</span>
            </div>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>