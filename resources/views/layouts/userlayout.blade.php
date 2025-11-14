<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Barangay Lagasit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.1/sweetalert2.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e5e7eb;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .user-info {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .user-info h2 {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
            padding-right: 2.5rem;
        }

        .user-info p {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .close-sidebar-btn {
            display: none;
            position: absolute;
            top: 0;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-sidebar-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .close-sidebar-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            display: block;
        }

        .verify-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 2rem;
            font-weight: 600;
            cursor: pointer;
            display: none;
            align-items: center;
            gap: 0.5rem;
            margin: 1.5rem 1.5rem 0;
            transition: all 0.3s ease;
        }

        .verify-btn.show {
            display: flex;
        }

        .verify-btn.pending {
            background: #fef3c7;
            color: #d97706;
            cursor: not-allowed;
            pointer-events: none;
        }

        .verify-btn.approved {
            background: #d1fae5;
            color: #059669;
        }

        .verify-btn.rejected {
            background: #fee2e2;
            color: #dc2626;
            cursor: not-allowed;
            pointer-events: none;
        }

        .verify-btn:not(.pending):not(.approved):not(.rejected):hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            background: #f8f9ff;
        }

        .nav-menu {
            margin-top: 2rem;
        }

        .nav-item {
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            border-left: 4px solid transparent;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            border-left-color: white;
        }

        .nav-item svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .nav-item.logout {
            color: #fca5a5;
            margin-top: 2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        /* Document Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .doc-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .doc-icon {
            width: 3rem;
            height: 3rem;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.5rem;
        }

        .doc-icon.green {
            background: #dcfce7;
        }

        .doc-icon.blue {
            background: #dbeafe;
        }

        .doc-icon.orange {
            background: #fed7aa;
        }

        .doc-icon.red {
            background: #fee2e2;
        }

        .doc-icon.purple {
            background: #e9d5ff;
        }

        .doc-card h3 {
            font-size: 0.95rem;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .doc-card .count {
            font-size: 2rem;
            font-weight: bold;
            color: #1f2937;
        }

        /* Two Column Layout */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        .section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            font-size: 1.5rem;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        /* Map Section */
        .map-container {
            width: 100%;
            height: 400px;
            background: #f3f4f6;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 8px;
        }

        /* Document Status */
        .status-message {
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
            color: #6b7280;
            text-align: center;
        }

        /* Emergency Hotlines */
        .hotline-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .hotline-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background: #f9fafb;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .hotline-item:hover {
            background: #f3f4f6;
        }

        .hotline-icon {
            width: 2rem;
            height: 2rem;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
        }

        .hotline-number {
            font-weight: 600;
            color: #1f2937;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .mobile-menu-btn:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6941a0 100%);
            transform: scale(1.05);
        }

        .mobile-menu-btn svg {
            width: 1.5rem;
            height: 1.5rem;
            display: block;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-overlay.active {
            opacity: 1;
        }

        /* Verification Modal */
        .verify-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            backdrop-filter: blur(5px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            padding: 1rem;
        }

        .verify-modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .verify-modal {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: slideUp 0.4s ease;
            z-index: 100000;
        }

        .verify-modal-header {
            padding: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            position: relative;
        }

        .verify-modal-header h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .verify-modal-header p {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .verify-close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            font-size: 1.5rem;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .verify-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .verify-modal-body {
            padding: 2rem;
        }

        .verify-form-group {
            margin-bottom: 1.5rem;
        }

        .verify-form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .verify-form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .verify-form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .file-upload-area {
            border: 2px dashed #e5e7eb;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .file-upload-area.dragover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .upload-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #9ca3af;
        }

        .upload-text {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .upload-text strong {
            color: #667eea;
        }

        .file-preview {
            margin-top: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
            display: none;
        }

        .file-preview.show {
            display: block;
        }

        .file-preview img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 0.5rem;
        }

        .verify-submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .verify-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .verify-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .swal2-container {
            z-index: 999999 !important;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block !important;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }

            .mobile-menu-btn.hidden {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            .close-sidebar-btn {
                display: block;
            }

            .mobile-overlay {
                display: block;
            }

            .mobile-overlay.active {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 2rem 1rem;
                padding-top: 5rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .header h1 {
                font-size: 1.5rem;
                padding: 0 1rem;
            }

            .content-grid {
                gap: 1rem;
            }

            .section {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <div class="mobile-overlay" id="mobileOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="user-info">
            <button class="close-sidebar-btn" id="closeSidebarBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
            <h2 id="userName">Loading...</h2>
            <p>Resident</p>
        </div>

        <button class="verify-btn" id="verifyBtn">
            <span id="verifyIcon">⚠️</span>
            <span id="verifyText">Verify</span>
        </button>

        <nav class="nav-menu">
            <a href="/userdashboard" class="nav-item active">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('user.requestdocs') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Request a Document
            </a>
            <a href="{{ route('user.documentstatus') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
                Document Status
            </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profile
            </a>

            <a href="#" class="nav-item logout" id="logoutBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                Logout
            </a>
        </nav>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>

    <div class="verify-modal-overlay" id="verifyModalOverlay">
        <div class="verify-modal">
            <div class="verify-modal-header">
                <button class="verify-close-btn" id="verifyCloseBtn">&times;</button>
                <h2>Verify Your Account</h2>
                <p>Upload a valid ID to verify your identity</p>
            </div>
            <div class="verify-modal-body">
                <form id="verifyForm">
                    <div class="verify-form-group">
                        <label for="idType">Select ID Type *</label>
                        <select id="idType" required>
                            <option value="">Choose ID type...</option>
                            <option value="national_id">National ID</option>
                            <option value="drivers_license">Driver's License</option>
                            <option value="passport">Passport</option>
                            <option value="voters_id">Voter's ID</option>
                            <option value="sss_id">SSS ID</option>
                            <option value="philhealth_id">PhilHealth ID</option>
                            <option value="postal_id">Postal ID</option>
                            <option value="prc_id">PRC ID</option>
                            <option value="school_id">School ID</option>
                            <option value="company_id">Company ID</option>
                        </select>
                    </div>
                    <div class="verify-form-group">
                        <label>Upload ID Image *</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <div class="upload-icon">📄</div>
                            <div class="upload-text">
                                <strong>Click to upload</strong> or drag and drop<br>
                                <small>PNG, JPG, JPEG (Max 5MB)</small>
                            </div>
                            <input type="file" id="idImage" accept="image/*" style="display: none;" required>
                        </div>
                        <div class="file-preview" id="filePreview">
                            <p><strong>Preview:</strong></p>
                            <img id="previewImage" src="" alt="ID Preview">
                        </div>
                    </div>
                    <button type="submit" class="verify-submit-btn">Submit for Verification</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.1/sweetalert2.min.js"></script>
    <script>
        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyC16Iu43RvCJuhE-xV5tq7CAWYbVvub1tw",
            authDomain: "budgettracker-fb865.firebaseapp.com",
            databaseURL: "https://budgettracker-fb865-default-rtdb.firebaseio.com",
            projectId: "budgettracker-fb865",
            storageBucket: "budgettracker-fb865.appspot.com",
            messagingSenderId: "720377155501",
            appId: "1:720377155501:web:cd6e163ba2e25f07cbdb24"
        };

        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
        
        // Make auth and database globally accessible
        window.auth = firebase.auth();
        window.database = firebase.database();
        
        // Also create const references for use in this script
        const auth = window.auth;
        const database = window.database;

        // Authentication Check - Must be logged in to access user pages
        let isAuthChecked = false;
        
        auth.onAuthStateChanged(function(user) {
            isAuthChecked = true;
            
            if (user) {
                // User is signed in with Firebase Auth
                console.log('✅ User authenticated:', user.uid);
                
                // Update sessionStorage with Firebase Auth UID
                sessionStorage.setItem('userId', user.uid);
                sessionStorage.setItem('userEmail', user.email);
                
                // Load user data
                loadUserData(user.uid);
            } else {
                // User is NOT signed in
                console.log('❌ User not authenticated, redirecting to homepage...');
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Authentication Required',
                    text: 'Please login to access this page.',
                    confirmButtonColor: '#667eea',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    sessionStorage.clear();
                    window.location.href = '/';
                });
            }
        });

        // Function to load user data from database
        function loadUserData(userId) {
            database.ref('users/' + userId).once('value')
                .then(snapshot => {
                    const userData = snapshot.val();
                    
                    if (userData) {
                        // Update UI with user data
                        const fullName = `${userData.firstName || ''} ${userData.lastName || ''}`.trim();
                        sessionStorage.setItem('userName', fullName);
                        sessionStorage.setItem('userRole', userData.role || 'user');
                        
                        document.getElementById('userName').textContent = fullName || 'User';
                        
                        // Check verification status
                        if (userData.accountStatus) {
                            updateVerifyButton(userData.accountStatus);
                        }
                    } else {
                        // User authenticated but no data in database
                        console.warn('User data not found in database');
                        document.getElementById('userName').textContent = 'User';
                    }
                })
                .catch(error => {
                    console.error('Error loading user data:', error);
                    document.getElementById('userName').textContent = 'User';
                });
        }

        // Function to update verify button based on status
        function updateVerifyButton(status) {
            const verifyBtn = document.getElementById('verifyBtn');
            const verifyIcon = document.getElementById('verifyIcon');
            const verifyText = document.getElementById('verifyText');

            if (!verifyBtn) return; // Element might not be loaded yet

            // Remove all status classes first
            verifyBtn.classList.remove('pending', 'approved', 'rejected', 'show');

            if (status === 'pending') {
                verifyBtn.classList.add('pending', 'show');
                verifyIcon.textContent = '⏳';
                verifyText.textContent = 'Pending';
            } else if (status === 'approved') {
                verifyBtn.classList.add('approved');
                // Don't add 'show' class - button stays hidden
                verifyIcon.textContent = '✓';
                verifyText.textContent = 'Approved';
            } else if (status === 'rejected') {
                verifyBtn.classList.add('rejected', 'show');
                verifyIcon.textContent = '✗';
                verifyText.textContent = 'Rejected';
            } else {
                // Not verified status
                verifyBtn.classList.add('show');
                verifyIcon.textContent = '⚠️';
                verifyText.textContent = 'Verify';
            }
        }

        // Load user name from sessionStorage (fallback for page refreshes)
        document.addEventListener('DOMContentLoaded', function() {
            // Wait a moment for auth check
            setTimeout(() => {
                if (!isAuthChecked) {
                    console.log('Auth check taking too long, showing loading...');
                }
            }, 3000);

            // Logout functionality
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                e.preventDefault();
                
                // Show confirmation dialog first
                Swal.fire({
                    title: 'Logout Confirmation',
                    text: 'Are you sure you want to logout?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#667eea',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, Logout',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // User confirmed, proceed with logout
                        Swal.fire({
                            title: 'Logging out...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                        
                        // Sign out from Firebase Auth
                        auth.signOut()
                            .then(() => {
                                console.log('✅ User signed out successfully');
                                sessionStorage.clear();
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Logged Out',
                                    text: 'You have been logged out successfully.',
                                    confirmButtonColor: '#667eea',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = '/';
                                });
                            })
                            .catch(error => {
                                console.error('Logout error:', error);
                                // Still redirect even if there's an error
                                sessionStorage.clear();
                                window.location.href = '/';
                            });
                    }
                });
            });

            // Set active nav item based on current page
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') === currentPath) {
                    item.classList.add('active');
                }
            });

            // Mobile menu functionality
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');

            function toggleSidebar() {
                sidebar.classList.toggle('active');
                mobileOverlay.classList.toggle('active');
                mobileMenuBtn.classList.toggle('hidden');
            }

            function closeSidebar() {
                sidebar.classList.remove('active');
                mobileOverlay.classList.remove('active');
                mobileMenuBtn.classList.remove('hidden');
            }

            mobileMenuBtn.addEventListener('click', toggleSidebar);
            mobileOverlay.addEventListener('click', closeSidebar);
            closeSidebarBtn.addEventListener('click', closeSidebar);

            // Close sidebar when clicking a nav item on mobile
            document.querySelectorAll('.nav-item').forEach(item => {
                item.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });

            // Close sidebar on window resize if screen becomes larger
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });

            // Verification Modal Functionality
            const verifyBtn = document.getElementById('verifyBtn');
            const verifyModalOverlay = document.getElementById('verifyModalOverlay');
            const verifyCloseBtn = document.getElementById('verifyCloseBtn');
            const verifyForm = document.getElementById('verifyForm');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const idImageInput = document.getElementById('idImage');
            const filePreview = document.getElementById('filePreview');
            const previewImage = document.getElementById('previewImage');
            let selectedFile = null;

            // Open verification modal
            verifyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Check if button has pending, approved, or rejected status
                if (verifyBtn.classList.contains('pending') ||
                    verifyBtn.classList.contains('approved') ||
                    verifyBtn.classList.contains('rejected')) {
                    return; // Don't open modal
                }

                verifyModalOverlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            });

            // Close verification modal
            function closeVerifyModal() {
                verifyModalOverlay.classList.remove('show');
                document.body.style.overflow = 'auto';
                verifyForm.reset();
                filePreview.classList.remove('show');
                selectedFile = null;
            }

            verifyCloseBtn.addEventListener('click', closeVerifyModal);

            // Close modal on overlay click
            verifyModalOverlay.addEventListener('click', function(e) {
                if (e.target === verifyModalOverlay) {
                    closeVerifyModal();
                }
            });

            // File upload area click
            fileUploadArea.addEventListener('click', function() {
                idImageInput.click();
            });

            // File input change
            idImageInput.addEventListener('change', function(e) {
                handleFileSelect(e.target.files[0]);
            });

            // Drag and drop functionality
            fileUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                fileUploadArea.classList.add('dragover');
            });

            fileUploadArea.addEventListener('dragleave', function() {
                fileUploadArea.classList.remove('dragover');
            });

            fileUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                fileUploadArea.classList.remove('dragover');
                handleFileSelect(e.dataTransfer.files[0]);
            });

            function handleFileSelect(file) {
                if (!file) return;

                // Validate file type
                if (!file.type.startsWith('image/')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File',
                        text: 'Please upload an image file (PNG, JPG, JPEG)',
                        confirmButtonColor: '#667eea'
                    });
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Please upload an image smaller than 5MB',
                        confirmButtonColor: '#667eea'
                    });
                    return;
                }

                selectedFile = file;

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    filePreview.classList.add('show');
                };
                reader.readAsDataURL(file);
            }

            // Handle verification form submission
            verifyForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const idType = document.getElementById('idType').value;
                const userId = sessionStorage.getItem('userId');

                if (!userId) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'User not logged in',
                        confirmButtonColor: '#667eea'
                    });
                    return;
                }

                if (!selectedFile) {
                    Swal.fire({
                        icon: 'error',
                        title: 'No File Selected',
                        text: 'Please select an ID image to upload',
                        confirmButtonColor: '#667eea'
                    });
                    return;
                }

                // Show loading
                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we process your ID',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                // Convert image to Base64 and save to Realtime Database
                const reader = new FileReader();
                reader.onload = function(e) {
                    const base64Image = e.target.result;

                    // Update user data in database with Base64 image
                    const updates = {
                        idType: idType,
                        idImage: base64Image,
                        accountStatus: 'pending',
                        verificationSubmittedAt: new Date().toISOString()
                    };

                    database.ref('users/' + userId).update(updates)
                        .then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Verification Submitted!',
                                text: 'Your ID has been submitted for verification. You will be notified once approved.',
                                confirmButtonColor: '#667eea',
                                timer: 3000
                            }).then(() => {
                                closeVerifyModal();

                                // Update verify button to pending status
                                updateVerifyButton('pending');
                            });
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Upload Failed',
                                text: 'Failed to submit verification: ' + error.message,
                                confirmButtonColor: '#667eea'
                            });
                        });
                };
                reader.readAsDataURL(selectedFile);
            });
        });
    </script>
</body>

</html>