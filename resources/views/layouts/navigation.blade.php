<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --orange: #f97316;
    --orange-dark: #ea580c;
    --orange-soft: #fff7ed;
    --charcoal: #1a1a2e;
    --gray: #6b7280;
    --light-gray: #f3f4f6;
}

.navbar {
    background: white;
    border-bottom: 2px solid #fed7aa;
    box-shadow: 0 2px 12px rgba(249, 115, 22, 0.08);
    position: sticky;
    top: 0;
    z-index: 50;
}

.navbar-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 70px;
    font-family: 'DM Sans', sans-serif;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: var(--charcoal);
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 900;
    transition: all 0.2s;
}

.navbar-brand:hover {
    color: var(--orange);
}

.navbar-logo-emoji {
    font-size: 28px;
}

.navbar-nav {
    display: flex;
    align-items: center;
    gap: 32px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.navbar-nav a {
    color: var(--gray);
    text-decoration: none;
    font-weight: 500;
    font-size: 15px;
    padding: 8px 0;
    border-bottom: 2px solid transparent;
    transition: all 0.2s;
}

.navbar-nav a:hover {
    color: var(--orange);
    border-bottom-color: var(--orange);
}

.navbar-nav a.active {
    color: var(--orange);
    border-bottom-color: var(--orange);
    font-weight: 600;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.user-dropdown {
    position: relative;
}

.user-trigger {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 16px;
    background: var(--orange-soft);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
    color: var(--charcoal);
}

.user-trigger:hover {
    background: #fdf2e8;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.15);
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--orange), #fb923c);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 16px;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    min-width: 240px;
    margin-top: 8px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 100;
}

.user-dropdown.active .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-header {
    padding: 16px;
    border-bottom: 1px solid #f3f4f6;
    background: var(--orange-soft);
    border-radius: 12px 12px 0 0;
}

.dropdown-user-name {
    font-weight: 700;
    color: var(--charcoal);
    font-size: 15px;
    margin: 0;
}

.dropdown-user-email {
    font-size: 12px;
    color: var(--gray);
    margin: 4px 0 0;
}

.dropdown-items {
    padding: 8px;
    list-style: none;
    margin: 0;
}

.dropdown-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: var(--charcoal);
    text-decoration: none;
    font-size: 14px;
    border-radius: 8px;
    transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
    border: none;
    background: none;
    cursor: pointer;
    width: 100%;
    text-align: left;
}

.dropdown-link:hover {
    background: var(--light-gray);
    color: var(--orange);
}

.dropdown-icon {
    font-size: 16px;
    opacity: 0.7;
}

.dropdown-divider {
    height: 1px;
    background: #f3f4f6;
    margin: 8px 0;
}

.auth-links {
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn-login {
    padding: 10px 20px;
    background: transparent;
    color: var(--orange);
    border: 1.5px solid var(--orange);
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
}

.btn-login:hover {
    background: var(--orange-soft);
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.2);
}

.btn-register {
    padding: 10px 20px;
    background: var(--orange);
    color: white;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
}

.btn-register:hover {
    background: var(--orange-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
}

.mobile-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--charcoal);
    font-size: 24px;
    cursor: pointer;
    padding: 8px;
    transition: all 0.2s;
}

.mobile-toggle:hover {
    color: var(--orange);
}

@media (max-width: 768px) {
    .navbar-inner {
        padding: 0 16px;
        height: 60px;
    }

    .mobile-toggle {
        display: block;
    }

    .navbar-nav {
        display: none;
        position: absolute;
        top: 60px;
        left: 0;
        right: 0;
        background: white;
        border-bottom: 2px solid #fed7aa;
        flex-direction: column;
        gap: 0;
        padding: 16px;
    }

    .navbar-nav.active {
        display: flex;
    }

    .navbar-nav a {
        padding: 12px 8px;
        border-bottom: none;
        border-left: 3px solid transparent;
        padding-left: 16px;
    }

    .navbar-nav a:hover,
    .navbar-nav a.active {
        border-left-color: var(--orange);
        background: var(--orange-soft);
    }

    .navbar-right {
        gap: 12px;
    }

    .user-trigger {
        padding: 8px 12px;
        font-size: 13px;
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .auth-links {
        display: none;
    }
}
</style>

<nav class="navbar">
    <div class="navbar-inner">
        <!-- Logo & Brand -->
        <a href="{{ route('books.index') }}" class="navbar-brand">
            <span class="navbar-logo-emoji">📚</span>
            <span>BookHaven</span>
        </a>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-toggle" onclick="toggleMobileMenu()">☰</button>

        <!-- Navigation Links -->
        <ul class="navbar-nav" id="navMenu">
            <li><a href="{{ route('books.index') }}" class="@if(request()->routeIs('books.index')) active @endif">🏠 Home</a></li>
            <li><a href="{{ route('books.index') }}" class="@if(request()->routeIs('books.index')) active @endif">📖 Explore Books</a></li>
            @auth
            <li><a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) active @endif">📊 Dashboard</a></li>
            @endauth
        </ul>

        <!-- Right Side - User/Auth -->
        <ul class="navbar-right">
            @auth
            <!-- User Dropdown -->
            <li class="user-dropdown" onclick="toggleUserDropdown()">
                <button class="user-trigger">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div style="text-align: left; font-size: 13px;">
                        <div style="font-weight: 700; color: var(--charcoal);">{{ Auth::user()->name }}</div>
                        <div style="font-weight: 500; color: var(--gray); font-size: 11px;">My Account</div>
                    </div>
                </button>

                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <p class="dropdown-user-name">{{ Auth::user()->name }}</p>
                        <p class="dropdown-user-email">{{ Auth::user()->email }}</p>
                    </div>

                    <ul class="dropdown-items">
                        <li class="dropdown-item">
                            <a href="{{ route('dashboard') }}" class="dropdown-link">
                                <span class="dropdown-icon">📊</span>
                                <span>My Dashboard</span>
                            </a>
                        </li>
                        <li class="dropdown-item">
                            <a href="{{ route('profile.edit') }}" class="dropdown-link">
                                <span class="dropdown-icon">⚙️</span>
                                <span>Settings & Profile</span>
                            </a>
                        </li>
                        <div class="dropdown-divider"></div>
                        <li class="dropdown-item">
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-link" style="color: #dc2626;">
                                    <span class="dropdown-icon">🚪</span>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </li>
            @endauth

            @guest
            <!-- Auth Links for Guests -->
            <li class="auth-links">
                <a href="{{ route('login') }}" class="btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn-register">Sign Up</a>
            </li>
            @endguest
        </ul>
    </div>
</nav>

<script>
let mobileMenuOpen = false;
let userDropdownOpen = false;

function toggleMobileMenu() {
    const navMenu = document.getElementById('navMenu');
    mobileMenuOpen = !mobileMenuOpen;
    navMenu.classList.toggle('active', mobileMenuOpen);
}

function toggleUserDropdown() {
    const dropdown = document.querySelector('.user-dropdown');
    userDropdownOpen = !userDropdownOpen;
    dropdown.classList.toggle('active', userDropdownOpen);
}

document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.user-dropdown');
    const trigger = document.querySelector('.user-trigger');

    if (dropdown && trigger && !dropdown.contains(event.target) && !trigger.contains(event.target)) {
        userDropdownOpen = false;
        dropdown.classList.remove('active');
    }
});
</script>

