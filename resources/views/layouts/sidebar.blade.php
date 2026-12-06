<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Navigation</title>
    <!-- Inclure Font Awesome depuis le dossier public de Laravel -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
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

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            color: var(--white);
            height: 100vh;
            transition: var(--transition);
            position: fixed;
            overflow-y: auto;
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
            color: var(--white);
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
        }
    </style>
</head>
<body>
    <!-- Sidebar Structure -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">School Soft</div>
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
                <i class="fas fa-user-graduate mr-4"></i>
                <span class="menu-text">Etudiants</span>
            </a>
            <a href="{{ route('inscription.index') }}" class="menu-item">
                <i class="menu-icon fas fa-user"></i>
                <span class="menu-text">Inscription</span>
            </a>
            <a href="{{ route('notes.index') }}" class="menu-item">
                <i class="menu-icon fas fa-link"></i>
                <span class="menu-text">Gestion de note</span>
            </a>
            <div class="menu-title">Administration</div>
            
            <a href="#" class="menu-item">
                <i class="menu-icon fas fa-users-cog"></i>
                <span class="menu-text">Utilisateurs</span>
            </a>
            
            <a href="#" class="menu-item">
                <i class="menu-icon fas fa-cog"></i>
                <span class="menu-text">Paramètres</span>
            </a>
        </nav>
    </aside>

    <script>
        // Toggle sidebar
        document.getElementById('toggleBtn').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });

        // Mobile toggle
        function handleMobileView() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768) {
                sidebar.classList.add('collapsed');
            } else {
                sidebar.classList.remove('collapsed');
            }
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', handleMobileView);
        window.addEventListener('resize', handleMobileView);

        // Active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const menuItems = document.querySelectorAll('.menu-item');
            
            menuItems.forEach(item => {
                if (item.href === currentUrl) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>