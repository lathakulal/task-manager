<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-grid-1x2-fill"></i>
        Task Manager
    </div>

    <a href="{{ route('dashboard') }}"
       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <div class="nav-section-title">
        Projects
    </div>

    <a href="{{ route('projects.index') }}"
       class="nav-link {{ request()->routeIs('projects.index') ? 'active' : '' }}">
        <i class="bi bi-folder2-open"></i>
        View Projects
    </a>

    <a href="{{ route('projects.create') }}"
       class="nav-link {{ request()->routeIs('projects.create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i>
        Add Project
    </a>

    <div class="nav-section-title">
        Account
    </div>

    <a href="{{ route('profile.edit') }}"
       class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i>
        Profile
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="nav-link logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </button>
    </form>

</aside>

<style>
.sidebar {
    width:250px;
    background:linear-gradient(180deg,#1e1b4b,#312e81);
    color:#fff;
    min-height:100vh;
    padding:20px 15px;
}

.brand{
    font-size:24px;
    font-weight:bold;
    margin-bottom:30px;
}

.nav-section-title{
    color:#bfc7ff;
    font-size:12px;
    text-transform:uppercase;
    margin:20px 0 10px;
}

.nav-link{
    display:flex;
    align-items:center;
    gap:10px;
    color:#fff;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:8px;
    transition:.3s;
}

.nav-link:hover{
    background:rgba(255,255,255,.12);
}

.nav-link.active{
    background:#4f46e5;
}

.logout-btn{
    width:100%;
    border:none;
    background:none;
    color:#fff;
    cursor:pointer;
    text-align:left;
    font-size:15px;
}
</style>