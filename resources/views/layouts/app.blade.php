<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | School Soft</title>
    @stack('styles')
    
</head>
<body>
    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="main-content" id="mainContent" style="margin-left: 250px; padding: 20px; transition: all 0.3s ease;">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>