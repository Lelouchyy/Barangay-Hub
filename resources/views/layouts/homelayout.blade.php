<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Lagasit - Transparency Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.1/sweetalert2.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            line-height: 1.6;
        }

        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideDown 0.8s ease-out;
        }

        .header-container {
            max-width: 100%;
            margin: 0;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .logo-text h1 {
            font-size: 1.5rem;
            color: #1a202c;
            margin-bottom: 0.125rem;
        }

        .logo-text p {
            font-size: 0.875rem;
            color: #64748b;
        }

        .header-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-login {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-login:hover {
            background: #667eea;
            color: white;
        }

        .btn-signup {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99998;
            backdrop-filter: blur(5px);
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .auth-modal {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 800px;
            max-height: 85vh;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: row;
            position: relative;
            animation: slideUp 0.4s ease;
            overflow: hidden;
            z-index: 99999;
        }

        .modal-left {
            flex: 1;
            min-width: 300px;
            padding: 2rem 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .modal-left img {
            width: 70%;
            max-width: 220px;
            margin-bottom: 1.25rem;
        }

        .modal-left h2 {
            font-size: 1.4rem;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .modal-left p {
            font-size: 0.875rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        .modal-right {
            flex: 1;
            min-width: 300px;
            padding: 2rem;
            position: relative;
            overflow-y: auto;
            max-height: 85vh;
        }

        .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #64748b;
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .close-btn:hover {
            color: #ef4444;
        }

        .modal-header {
            text-align: center;
        }

      

        .modal-header h2 {
            font-size: 1.5rem;
            color: #1a202c;
            margin-bottom: 0.25rem;
        }

        .modal-header p {
            color: #64748b;
            font-size: 0.813rem;
        }

        .form-row {
            display: flex;
            gap: 0.625rem;
        }

        .form-group {
            margin-bottom: 0.875rem;
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            color: #374151;
            font-weight: 500;
            font-size: 0.75rem;
        }

        .form-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.813rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .submit-btn {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.938rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.75rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .toggle-auth {
            text-align: center;
            margin-top: 1.25rem;
            color: #64748b;
            font-size: 0.813rem;
        }

        .toggle-auth a {
            color: #667eea;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .toggle-auth a:hover {
            text-decoration: underline;
        }

        .password-hint {
            font-size: 0.688rem;
            color: #64748b;
            margin-top: 0.2rem;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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

        @media (max-width: 768px) {
            .auth-modal {
                flex-direction: column;
                max-width: 95%;
                max-height: 90vh;
            }

            .modal-left {
                min-width: auto;
                padding: 1.5rem 1rem;
            }

            .modal-left img {
                max-width: 150px;
                margin-bottom: 0.75rem;
            }

            .modal-left h2 {
                font-size: 1.25rem;
                margin-bottom: 0.5rem;
            }

            .modal-left p {
                font-size: 0.813rem;
            }

            .modal-right {
                min-width: auto;
                padding: 1.5rem 1.25rem;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .form-group {
                margin-bottom: 0.75rem;
            }

            .modal-header {
                margin-bottom: 1.25rem;
            }

            .modal-header h2 {
                font-size: 1.35rem;
            }

            .header-container {
                padding: 1rem;
            }

            .logo-text h1 {
                font-size: 1.25rem;
            }

            .btn {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
            }
        }

        .swal2-container {
            z-index: 99999 !important;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo-section">
                <div class="logo">🏘️</div>
                <div class="logo-text">
                    <h1>Barangay Lagasit</h1>
                    <p>Transparency Portal</p>
                </div>
            </div>
            <div class="header-buttons">
                <button class="btn btn-login" id="loginBtn">Login</button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Login Modal -->
    <div class="modal-overlay" id="loginModal">
        <div class="auth-modal">
            <div class="modal-left">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/login-page-4468581-3783954.png" alt="Login Illustration">
                <h2>Welcome Back!</h2>
                <p>Login to access your account and request documents from Barangay Lagasit</p>
            </div>
            <div class="modal-right">
                <button class="close-btn" id="closeLogin">&times;</button>
                <div class="modal-header">
                    <h2>Login</h2>
                </div>
                <form id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" class="form-input" required>
                    </div>
                    <button type="submit" class="submit-btn">Login</button>
                </form>
                <div class="toggle-auth">
                    Don't have an account? <a id="goToSignup">Sign up</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal-overlay" id="signupModal">
        <div class="auth-modal">
            <div class="modal-left">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/sign-up-page-1886582-1598253.png" alt="Signup Illustration">
                <h2>Want to Request a Document?</h2>
                <p>Better Login now! or Register if you still don't have an account!</p>
            </div>
            <div class="modal-right">
                <button class="close-btn" id="closeSignup">&times;</button>
                <div class="modal-header">
                    <h2>Register</h2>
                </div>
                <form id="signupForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" class="form-input" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="middleName">Middle Name</label>
                            <input type="text" id="middleName" class="form-input" placeholder="Optional">
                        </div>
                        <div class="form-group">
                            <label for="suffix">Suffix</label>
                            <input type="text" id="suffix" class="form-input" placeholder="Jr., Sr., etc.">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="signupEmail">Email</label>
                        <input type="email" id="signupEmail" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="signupPassword">Password</label>
                        <input type="password" id="signupPassword" class="form-input" required minlength="6">
                        <div class="password-hint">Password must be at least 6 characters long</div>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" class="form-input" required>
                    </div>
                    <button type="submit" class="submit-btn">Sign Up</button>
                </form>
                <div class="toggle-auth">
                    Already have an account? <a id="goToLogin">Login</a>
                </div>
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
            storageBucket: "budgettracker-fb865.firebasestorage.app",
            messagingSenderId: "720377155501",
            appId: "1:720377155501:web:cd6e163ba2e25f07cbdb24"
        };

        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();
        const database = firebase.database();
        console.log("✅ Firebase initialized with Authentication");

        // Get DOM elements
        const loginBtn = document.getElementById('loginBtn');
        const loginModal = document.getElementById('loginModal');
        const signupModal = document.getElementById('signupModal');
        const closeLogin = document.getElementById('closeLogin');
        const closeSignup = document.getElementById('closeSignup');
        const goToSignup = document.getElementById('goToSignup');
        const goToLogin = document.getElementById('goToLogin');
        const loginForm = document.getElementById('loginForm');
        const signupForm = document.getElementById('signupForm');

        // Open login modal
        loginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            console.log('Login button clicked');
            loginModal.classList.add('show');
            document.body.style.overflow = 'hidden';
            console.log('Modal should be visible now');
        });

        // Close modals
        function closeModals() {
            loginModal.classList.remove('show');
            signupModal.classList.remove('show');
            document.body.style.overflow = 'auto';
            loginForm.reset();
            signupForm.reset();
        }

        closeLogin.addEventListener('click', closeModals);
        closeSignup.addEventListener('click', closeModals);

        // Switch between modals
        goToSignup.addEventListener('click', () => {
            loginModal.classList.remove('show');
            signupModal.classList.add('show');
        });

        goToLogin.addEventListener('click', () => {
            signupModal.classList.remove('show');
            loginModal.classList.add('show');
        });

        // Close on outside click
        loginModal.addEventListener('click', (e) => {
            if (e.target === loginModal) closeModals();
        });

        signupModal.addEventListener('click', (e) => {
            if (e.target === signupModal) closeModals();
        });

        // Close with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModals();
        });

        // Handle Signup
        signupForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const middleName = document.getElementById('middleName').value.trim();
            const suffix = document.getElementById('suffix').value.trim();
            const email = document.getElementById('signupEmail').value.trim();
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match. Please try again.',
                    confirmButtonColor: '#667eea'
                });
                return;
            }

            if (password.length < 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Weak Password',
                    text: 'Password must be at least 6 characters long.',
                    confirmButtonColor: '#667eea'
                });
                return;
            }

            Swal.fire({
                title: 'Creating Account...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            // Create user with Firebase Authentication
            auth.createUserWithEmailAndPassword(email, password)
                .then((userCredential) => {
                    // User created in Firebase Auth
                    const user = userCredential.user;
                    const userId = user.uid;

                    // Save additional user data to Realtime Database
                    const userData = {
                        firstName,
                        lastName,
                        middleName,
                        suffix,
                        email,
                        uid: userId, // Store Firebase Auth UID
                        createdAt: new Date().toISOString(),
                        role: 'user',
                        // Fixed address information
                        barangay: 'Lagasit',
                        city: 'San Quintin',
                        province: 'Pangasinan',
                        postalCode: '2444'
                    };

                    // Save to Realtime Database using UID as key
                    return database.ref('users/' + userId).set(userData);
                })
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Account Created!',
                        text: 'Your account has been created successfully. You can now login.',
                        confirmButtonColor: '#667eea',
                        timer: 2000
                    }).then(() => {
                        signupModal.classList.remove('show');
                        loginModal.classList.add('show');
                        document.getElementById('loginEmail').value = email;
                        signupForm.reset();
                    });
                })
                .catch(error => {
                    console.error('Signup error:', error);
                    let errorMessage = 'Failed to create account.';
                    
                    // Handle specific Firebase Auth errors
                    if (error.code === 'auth/email-already-in-use') {
                        errorMessage = 'This email is already registered. Please login or use a different email.';
                    } else if (error.code === 'auth/invalid-email') {
                        errorMessage = 'Invalid email address format.';
                    } else if (error.code === 'auth/weak-password') {
                        errorMessage = 'Password should be at least 6 characters.';
                    } else {
                        errorMessage = error.message;
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#667eea'
                    });
                });
        });

        // Handle Login with Firebase Authentication
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const email = document.getElementById('loginEmail').value.trim();
            const password = document.getElementById('loginPassword').value;

            Swal.fire({
                title: 'Logging in...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            // Sign in with Firebase Authentication
            auth.signInWithEmailAndPassword(email, password)
                .then((userCredential) => {
                    const user = userCredential.user;
                    const userId = user.uid;

                    // Get user data from Realtime Database
                    return database.ref('users/' + userId).once('value');
                })
                .then(snapshot => {
                    if (snapshot.exists()) {
                        const userData = snapshot.val();
                        const userRole = userData.role || 'user';
                        const userId = snapshot.key;
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Successful!',
                            text: `Welcome back, ${userData.firstName}!`,
                            confirmButtonColor: '#667eea',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            // Store user info in session storage
                            sessionStorage.setItem('userId', userId);
                            sessionStorage.setItem('userEmail', email);
                            sessionStorage.setItem('userName', userData.firstName + ' ' + userData.lastName);
                            sessionStorage.setItem('userRole', userRole);
                            
                            // Role-based navigation
                            if (userRole === 'admin') {
                                console.log('Redirecting to admin dashboard...');
                                window.location.href = '/admindashboard';
                            } else {
                                console.log('Redirecting to user dashboard...');
                                window.location.href = '/userdashboard';
                            }
                        });
                    } else {
                        // User authenticated but no data in database (shouldn't happen)
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'User data not found. Please contact support.',
                            confirmButtonColor: '#667eea'
                        });
                    }
                })
                .catch(error => {
                    console.error('Login error:', error);
                    let errorMessage = 'Login failed. Please try again.';
                    
                    // Handle specific Firebase Auth errors
                    if (error.code === 'auth/user-not-found') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Account Not Found',
                            text: 'No account found with this email. Please sign up first.',
                            confirmButtonColor: '#667eea',
                            showCancelButton: true,
                            cancelButtonText: 'Sign Up',
                            confirmButtonText: 'Try Again'
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.cancel) {
                                loginModal.classList.remove('show');
                                signupModal.classList.add('show');
                            }
                        });
                    } else if (error.code === 'auth/wrong-password') {
                        errorMessage = 'Incorrect password. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            text: errorMessage,
                            confirmButtonColor: '#667eea'
                        });
                    } else if (error.code === 'auth/invalid-email') {
                        errorMessage = 'Invalid email address format.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Email',
                            text: errorMessage,
                            confirmButtonColor: '#667eea'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message,
                            confirmButtonColor: '#667eea'
                        });
                    }
                });
        });
    </script>
</body>
</html>