<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts 
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
-->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Styles -->
@vite('resources/css/app.css')
    <!-- Styles -->
    @vite('resources/css/app.css')
    
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --secondary: #6c757d;
            --dark: #2c3e50;
            --light: #f8f9fa;
            --white: #ffffff;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            color: var(--white);
            transition: var(--transition);
            overflow-y: auto;
            height: 100vh;
            position: sticky;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .toggle-btn:hover {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-title {
            padding: 10px 20px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--white);
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
            white-space: nowrap;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--primary);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 3px solid var(--primary);
            font-weight: 500;
        }

        .menu-icon {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: var(--transition);
        }

        .menu-text {
            transition: var(--transition);
        }

        /* Collapsed State */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .menu-title {
            display: none;
        }

        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 12px 0;
        }

        .sidebar.collapsed .menu-icon {
            margin-right: 0;
            font-size: 1.3rem;
        }

        .sidebar.collapsed .logo {
            display: none;
        }

        .sidebar.collapsed .sidebar-header {
            justify-content: center;
            padding: 20px 0;
        }

        /* Top Navigation Bar */
        .top-navbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-navbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .breadcrumb {
            font-size: 0.9rem;
            color: var(--secondary);
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .top-navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 50px;
            transition: var(--transition);
            position: relative;
        }

        .user-profile:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark);
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--secondary);
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 200px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            padding: 10px 0;
            margin-top: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            z-index: 1000;
        }

        .profile-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--primary);
        }

        .dropdown-divider {
            height: 1px;
            background: rgba(0, 0, 0, 0.1);
            margin: 5px 0;
        }

        .logout-btn {
            color: #e74c3c;
        }

        .logout-btn:hover {
            background: rgba(231, 76, 60, 0.1);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        .page-header {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-content {
            padding: 20px;
            flex: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-collapsed-width);
            }

            .menu-text,
            .menu-title,
            .logo {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 12px 0;
            }

            .menu-icon {
                margin-right: 0;
                font-size: 1.3rem;
            }

            .sidebar-header {
                justify-content: center;
                padding: 20px 0;
            }

            .sidebar.expanded {
                width: var(--sidebar-width);
            }

            .sidebar.expanded .menu-text,
            .sidebar.expanded .menu-title,
            .sidebar.expanded .logo {
                display: block;
            }

            .sidebar.expanded .menu-item {
                justify-content: flex-start;
                padding: 12px 20px;
            }

            .sidebar.expanded .menu-icon {
                margin-right: 15px;
                font-size: 1.1rem;
            }

            .sidebar.expanded .sidebar-header {
                justify-content: space-between;
                padding: 20px;
            }

            .top-navbar {
                padding: 12px 15px;
            }

            .user-info {
                display: none;
            }

            .breadcrumb {
                font-size: 0.8rem;
            }
        }
    </style>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">

</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">{{ config('app.name', 'Laravel') }}</div>
            <button class="toggle-btn" id="toggleBtn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="sidebar-menu">
            <div class="menu-title">Gestion Des Notes</div>
            
            <a href="{{ route('ue.index') }}" class="menu-item">
                <i class="menu-icon fas fa-book"></i>
                <span class="menu-text">Unités d'Enseignement</span>
            </a>
            
            <a href="{{ route('ecue.index') }}" class="menu-item">
                <i class="menu-icon fas fa-book-open"></i>
                <span class="menu-text">Eléments Constitutifs d'une UE</span>
            </a>
            
            <a href="{{ route('formation.index') }}" class="menu-item">
                <i class="menu-icon fas fa-graduation-cap"></i>
                <span class="menu-text">Formations</span>
            </a>
            
            <a href="{{ route('ue_ecue.index') }}" class="menu-item">
                <i class="menu-icon fas fa-link"></i>
                <span class="menu-text">Affectation d'ECUE à une UE</span>
            </a>
            
            <a href="{{ route('etudiant.index') }}" class="menu-item">
                <i class="menu-icon fas fa-user-graduate"></i>
                <span class="menu-text">Etudiants</span>
            </a>
            
            <a href="{{ route('inscription.index') }}" class="menu-item">
                <i class="menu-icon fas fa-user"></i>
                <span class="menu-text">Inscription</span>
            </a>
            
            <a href="{{ route('notes.index') }}" class="menu-item">
                <i class="menu-icon fas fa-sticky-note"></i>
                <span class="menu-text">Gestion de note</span>
            </a>
            
            <div class="menu-title">Administration</div>
            
            
            
            <a href="/profile" class="menu-item">
                <i class="menu-icon fas fa-cog"></i>
                <span class="menu-text">Profil</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation Bar -->
        <nav class="top-navbar">
            <div class="top-navbar-left">
                <div class="breadcrumb">
                    @if(isset($breadcrumb))
                        {!! $breadcrumb !!}
                    @else
                        <a href="{{ url('/dashboard') }}">Tableau de bord</a>
                    @endif
                </div>
            </div>
            
            <div class="top-navbar-right">
                <!-- User Profile Dropdown -->
                <div class="user-profile" id="userProfile">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                    @auth
    <div class="user-avatar">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </div>
    <div class="user-info">
        <span class="user-name">{{ auth()->user()->name }}</span>
        <span class="user-role">
            {{ auth()->user()->getRoleNames()->first() ?? 'Utilisateur' }}
        </span>
    </div>
@endauth

                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.9rem;"></i>
                    
                    <!-- Dropdown Menu -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="/profile" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>Mon Profil</span>
                        </a>
                        <a href="/dashboard" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Paramètres</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn" style="width: 100%; border: none; background: none; text-align: left;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>


    
    @if(session('permission_error'))
<div class="permission-modal-overlay"
     id="permissionModal"
     onclick="closePermissionModal()">

    <div class="permission-modal" onclick="event.stopPropagation()">
        <div class="permission-modal-header">
            <span>Accès refusé</span>
            <button class="permission-close" onclick="closePermissionModal()">×</button>
        </div>

        <div class="permission-modal-body">
            {{ session('permission_error') }}
        </div>

        <div class="permission-modal-footer">
            <button class="permission-btn" onclick="closePermissionModal()">
                Fermer
            </button>
        </div>
    </div>
</div>
@endif

 
        <!-- Page Header (Optional) -->
        @isset($header)
            <header class="page-header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="page-content">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    @vite('resources/js/app.js')
    
    <script>
        // Toggle sidebar
        document.getElementById('toggleBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('expanded');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('expanded');
            } else {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('expanded');
            }
        });

        // Initialize based on screen size
        window.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        });

        // Highlight active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const menuItems = document.querySelectorAll('.sidebar-menu .menu-item');
            
            menuItems.forEach(item => {
                if (item.href === currentUrl) {
                    item.classList.add('active');
                }
            });
        });

        // Toggle profile dropdown
        const userProfile = document.getElementById('userProfile');
        const profileDropdown = document.getElementById('profileDropdown');
        
        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Close dropdown when clicking on dropdown item
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });


        function closePermissionModal() {
        const modal = document.getElementById('permissionModal');
        if (modal) {
            modal.remove();
        }
    }
    </script>
</body>
</html>