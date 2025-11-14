<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Hub</title>
<!-- Add SweetAlert2 CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Top Navigation */
        .top-nav {
            background-color: white;
            height: 70px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 20px;
            transition: left 0.3s ease;
        }

        .top-nav.sidebar-collapsed {
            left: 60px;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
            margin-right: 20px;
            padding: 8px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .menu-toggle:hover {
            background-color: #f0f0f0;
        }

        .system-title {
            color: #2196F3;
            font-size: 24px;
            font-weight: 600;
            margin-right: auto;
        }

        .search-container {
            position: relative;
            margin-right: 20px;
        }

        .search-input {
            padding: 8px 40px 8px 16px;
            border: 1px solid #ddd;
            border-radius: 20px;
            width: 300px;
            font-size: 14px;
            outline: none;
            background-color: #f8f9fa;
        }

        .search-input:focus {
            border-color: #2196F3;
            background-color: white;
        }

        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 16px;
        }

        .notification-bell {
            position: relative;
            background: none;
            border: none;
            font-size: 20px;
            color: #666;
            cursor: pointer;
            margin-right: 20px;
            padding: 8px;
            border-radius: 50%;
            transition: background-color 0.2s;
        }

        .notification-bell:hover {
            background-color: #f0f0f0;
        }

        .notification-badge {
            position: absolute;
            top: 2px;
            right: 2px;
            background-color: #ff4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background-color 0.2s;
        }

        .user-profile:hover {
            background-color: #f0f0f0;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #2196F3;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 8px;
        }

        .user-name {
            font-weight: 500;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background-color: white;
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            z-index: 999;
            transition: width 0.3s ease, transform 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar.collapsed .sidebar-header {
            padding: 20px 10px;
            justify-content: center;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            height: 70px;
            display: flex;
            align-items: center;
        }

        .sidebar-title {
            font-weight: 600;
            color: #333;
            white-space: nowrap;
            transition: opacity 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed .sidebar-title {
            opacity: 0;
            width: 0;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #666;
            white-space: nowrap;
            transition: opacity 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed .sidebar-subtitle {
            opacity: 0;
            width: 0;
        }

        .nav-menu {
            list-style: none;
            padding: 20px 0;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #666;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 0 25px 25px 0;
            margin-right: 20px;
            position: relative;
        }

        .nav-link:hover {
            background-color: #f0f8ff;
            color: #2196F3;
        }

        .nav-link.active {
            background-color: #2196F3;
            color: white;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-text {
            white-space: nowrap;
            transition: opacity 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            width: 0;
        }

        .sidebar.collapsed .nav-link {
            margin-right: 0;
            border-radius: 8px;
            justify-content: center;
            padding: 12px;
            margin: 8px 10px;
        }

        .sidebar.collapsed .nav-icon {
            margin-right: 0;
        }

        /* Logout Button in Sidebar */
        .sidebar-logout {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .sidebar-logout {
            left: 10px;
            right: 10px;
        }

        .logout-btn {
            width: fit-content;
            display: flex;
            align-items: center;
            padding: 12px;
            border: none;
            border-radius: 8px;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            justify-content: center;
            margin: auto;
        }

        .logout-btn:hover {
            background-color: #ff3742;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 71, 87, 0.3);
        }

        .logout-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-text {
            white-space: nowrap;
            transition: opacity 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed .logout-text {
            opacity: 0;
            width: 0;
        }

        .sidebar.collapsed .logout-btn {
            justify-content: center;
            padding: 12px;
        }

        .sidebar.collapsed .logout-icon {
            margin-right: 0;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            margin-top: 70px;
            padding: 20px;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - 70px);
        }

        .main-content.sidebar-collapsed {
            margin-left: 60px;
        }

        /* Icons using CSS */
        .icon-dashboard::before { 
            content: "📊";
            font-size: 18px;
            display: block;
        }
        .icon-projects::before { 
            content: "📁";
            font-size: 18px;
            display: block;
        }
        .icon-announcements::before { 
            content: "📢";
            font-size: 18px;
            display: block;
        }
        .icon-request::before { 
            content: "📄";
            font-size: 18px;
            display: block;
        }

        .icon-residents::before { 
            content: "👥";
            font-size: 18px;
            display: block;
        }
        .icon-logout::before { 
            content: "🚪";
            font-size: 18px;
            display: block;
        }

        /* Ensure icons remain visible when collapsed */
        .sidebar.collapsed .nav-icon::before,
        .sidebar.collapsed .logout-icon::before {
            opacity: 1 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .top-nav {
                left: 0;
            }
            
            .search-input {
                width: 200px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-nav" id="topNav">
        <button class="menu-toggle" id="menuToggle">☰</button>
        <h1 class="system-title">Barangay Hub</h1>
        
        <div class="user-profile">
            <div class="user-avatar">A</div>
            <span class="user-name">Admin User</span>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
           
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{route('admin.dashboard')}}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon icon-dashboard"></span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('admin.project')}}" class="nav-link {{ request()->routeIs('admin.project') ? 'active' : '' }}">
                    <span class="nav-icon icon-projects"></span>
                    <span class="nav-text">Projects</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('admin.residents')}}" class="nav-link {{ request()->routeIs('admin.residents') ? 'active' : '' }}">
                    <span class="nav-icon icon-residents"></span>
                    <span class="nav-text">Residents</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('admin.request')}}" class="nav-link {{ request()->routeIs('admin.request') ? 'active' : '' }}">
                    <span class="nav-icon icon-request"></span>
                    <span class="nav-text">Online Request</span>
                </a>
            </li>


            <li class="nav-item">
                <a href="{{route('admin.announcement')}}" class="nav-link {{ request()->routeIs('admin.announcement') ? 'active' : '' }}">
                    <span class="nav-icon icon-announcements"></span>
                    <span class="nav-text">Announcements</span>
                </a>
            </li>
        </ul>

        <!-- Logout Button -->
        <div class="sidebar-logout">
            <button class="logout-btn" id="logoutBtn">
                <span class="logout-icon icon-logout"></span>
                <span class="logout-text">Logout</span>
            </button>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content" id="mainContent">
        @yield('content')
    </main>

    <script>
        // Toggle sidebar functionality
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const topNav = document.getElementById('topNav');
        const mainContent = document.getElementById('mainContent');

        menuToggle.addEventListener('click', function() {
            const isCollapsed = sidebar.classList.contains('collapsed');
            
            if (window.innerWidth <= 768) {
                // Mobile behavior
                sidebar.classList.toggle('mobile-open');
            } else {
                // Desktop behavior
                sidebar.classList.toggle('collapsed');
                topNav.classList.toggle('sidebar-collapsed');
                mainContent.classList.toggle('sidebar-collapsed');
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Logout functionality
        document.getElementById('logoutBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ff4757',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading message
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    
                    // Sign out from Firebase Auth if available
                    if (window.auth) {
                        window.auth.signOut()
                            .then(() => {
                                console.log('✅ Admin signed out successfully');
                                sessionStorage.clear();
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Logged Out',
                                    text: 'You have been logged out successfully.',
                                    confirmButtonColor: '#2196F3',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = '/';
                                });
                            })
                            .catch(error => {
                                console.error('Logout error:', error);
                                sessionStorage.clear();
                                window.location.href = '/';
                            });
                    } else {
                        // Fallback if Firebase Auth not initialized
                        sessionStorage.clear();
                        setTimeout(() => {
                            window.location.href = '/';
                        }, 1500);
                    }
                }
            });
        });
    </script>
    
    <!-- Firebase Scripts -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    
    <script>
        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyC16Iu43RvCJuhE-xV5tq7CAWYbVvub1tw",
            authDomain: "budgettracker-fb865.firebaseapp.com",
            databaseURL: "https://budgettracker-fb865-default-rtdb.firebaseio.com",
            projectId: "budgettracker-fb865",
            storageBucket: "budgettracker-fb865.firebasestorage.app",
            messagingSenderId: "720377155501",
            appId: "1:720377155501:web:cd6e163ba2e25f07cbdb24"
        };

        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
        
        // Make auth and database globally accessible
        window.auth = firebase.auth();
        window.database = firebase.database();
        
        const auth = window.auth;
        const database = window.database;
        
        console.log("✅ Firebase initialized for admin");

        // Check if user has admin role (simplified check)
        const userId = sessionStorage.getItem('userId');
        const userRole = sessionStorage.getItem('userRole');
        
        if (!userId) {
            console.log('❌ No user ID in session');
            Swal.fire({
                icon: 'warning',
                title: 'Authentication Required',
                text: 'Please login to access the admin dashboard.',
                confirmButtonColor: '#2196F3',
                allowOutsideClick: false
            }).then(() => {
                window.location.href = '/';
            });
        } else {
            // Verify admin role from database
            database.ref('users/' + userId).once('value')
                .then(snapshot => {
                    const userData = snapshot.val();
                    
                    if (userData && userData.role === 'admin') {
                        console.log('✅ Admin access confirmed for user:', userData.email);
                        // Update session with latest info
                        sessionStorage.setItem('userRole', 'admin');
                    } else {
                        console.log('❌ User does not have admin role');
                        Swal.fire({
                            icon: 'error',
                            title: 'Access Denied',
                            text: 'You do not have admin privileges. Please contact the administrator.',
                            confirmButtonColor: '#2196F3',
                            allowOutsideClick: false
                        }).then(() => {
                            sessionStorage.clear();
                            window.location.href = '/';
                        });
                    }
                })
                .catch(error => {
                    console.error('Error checking admin status:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to verify admin access. Please try logging in again.',
                        confirmButtonColor: '#2196F3'
                    }).then(() => {
                        sessionStorage.clear();
                        window.location.href = '/';
                    });
                });
        }
    </script>
</body>
</html>