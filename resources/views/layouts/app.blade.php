<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Management Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo"><i class="fas fa-graduation-cap"></i></div>
            <span>EduManage</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i><span class="nav-text">Dashboard</span>
                </a>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="nav-section">
                <div class="nav-section-title">Master Data</div>
                <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i><span class="nav-text">Data Siswa</span>
                </a>
                <a href="{{ route('guru.index') }}" class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i><span class="nav-text">Data Guru</span>
                </a>
                <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <i class="fas fa-school"></i><span class="nav-text">Data Kelas</span>
                </a>
                <a href="{{ route('mapel.index') }}" class="nav-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i><span class="nav-text">Mata Pelajaran</span>
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Akademik</div>
                <a href="{{ route('nilai.index') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i><span class="nav-text">Nilai</span>
                </a>
                <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i><span class="nav-text">Absensi</span>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <i class="fas fa-bullhorn"></i><span class="nav-text">Pengumuman</span>
                </a>
            </div>
            @elseif(auth()->user()->role === 'guru')
            <div class="nav-section">
                <div class="nav-section-title">Akademik</div>
                <a href="{{ route('nilai.index') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i><span class="nav-text">Nilai</span>
                </a>
                <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i><span class="nav-text">Absensi</span>
                </a>
            </div>
            @endif
        </nav>
        <div class="sidebar-footer">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }}</div>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="main-content" id="mainContent">
        <header class="topbar">
            <div class="topbar-left">
                <button class="toggle-sidebar" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <div class="page-title">@yield('page-title', 'Dashboard')<small>@yield('page-subtitle')</small></div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn"><i class="fas fa-bell"></i><span class="badge-dot"></span></button>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="topbar-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
                </form>
            </div>
        </header>
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i>
                    @foreach($errors->all() as $e) {{ $e }} @if(!$loop->last), @endif @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('collapsed');
    }
    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(el => { setTimeout(() => { el.style.opacity='0'; el.style.transform='translateY(-10px)'; setTimeout(()=>el.remove(),300); }, 5000); });
    </script>

    {{-- REALTIME NOTIFICATION LIBRARIES --}}
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>

    <script>
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });

        // Listen for realtime notifications
        window.Echo.channel('notifications')
            .listen('.notification.sent', (e) => {
                console.log('Realtime Notification Received:', e);
                
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `alert alert-success`;
                notification.style.position = 'fixed';
                notification.style.top = '20px';
                notification.style.right = '20px';
                notification.style.zIndex = '9999';
                notification.style.minWidth = '300px';
                notification.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
                notification.innerHTML = `
                    <i class="fas fa-bolt" style="color:var(--accent-neon)"></i>
                    <div>
                        <strong style="display:block">Realtime Update</strong>
                        <span>${e.message}</span>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                // Auto-remove after 8 seconds
                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(50px)';
                    setTimeout(() => notification.remove(), 500);
                }, 8000);

                // Optional: Sound notification
                // const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                // audio.play();
            });
    </script>
    @yield('scripts')
</body>
</html>
