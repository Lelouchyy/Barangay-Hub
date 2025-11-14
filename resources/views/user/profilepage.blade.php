@extends('layouts.userlayout')
@section('content')

<style>
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        color: white;
        text-align: center;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 3rem;
        color: #667eea;
        font-weight: bold;
        border: 5px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .profile-name {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-email {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .profile-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .profile-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .profile-card.full-width {
        grid-column: 1 / -1;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-title svg {
        width: 24px;
        height: 24px;
        color: #667eea;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s ease;
        background: #f9fafb;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-input:disabled {
        background: #f3f4f6;
        cursor: not-allowed;
        color: #6b7280;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .btn {
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: #667eea;
        color: white;
    }

    .btn-primary:hover {
        background: #5568d3;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .info-item {
        padding: 1rem;
        background: #f9fafb;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.875rem;
    }

    .info-value {
        font-weight: 600;
        color: #1f2937;
        font-size: 1rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-top: 1rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        color: white;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .profile-content {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .button-group {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-overlay.active {
        display: flex;
    }

    .spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="profile-container">
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar" id="profileAvatar">
            <span id="avatarInitials">U</span>
        </div>
        <h1 class="profile-name" id="profileName">Loading...</h1>
        <p class="profile-email" id="profileEmail">loading@example.com</p>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Personal Information Card -->
        <div class="profile-card">
            <h2 class="card-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Personal Information
            </h2>
            <form id="personalInfoForm">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-input" id="firstName" placeholder="Enter your first name">
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-input" id="lastName" placeholder="Enter your last name">
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-input" id="email" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-input" id="phone" placeholder="Enter your phone number">
                </div>
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Save Changes
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="loadUserProfile()">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Address Information Card -->
        <div class="profile-card">
            <h2 class="card-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Address Information
            </h2>
            <form id="addressForm">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Zone</label>
                        <select class="form-input" id="zone" required>
                            <option value="">Select Zone</option>
                            <option value="Zone 1">Zone 1</option>
                            <option value="Zone 2">Zone 2</option>
                            <option value="Zone 3">Zone 3</option>
                            <option value="Zone 4">Zone 4</option>
                            <option value="Zone 5">Zone 5</option>
                            <option value="Zone 6">Zone 6</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">House Number</label>
                        <input type="text" class="form-input" id="houseNumber" placeholder="Enter house number" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Barangay</label>
                    <input type="text" class="form-input" id="barangay" value="Lagasit" disabled>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Municipality</label>
                        <input type="text" class="form-input" id="city" value="San Quintin" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Province</label>
                        <input type="text" class="form-input" id="province" value="Pangasinan" disabled>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Postal Code</label>
                    <input type="text" class="form-input" id="postalCode" value="2444" disabled>
                </div>
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Address
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Statistics Card -->
        <div class="profile-card full-width">
            <h2 class="card-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Account Statistics
            </h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number" id="totalRequests">0</div>
                    <div class="stat-label">Total Requests</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="completedRequests">0</div>
                    <div class="stat-label">Completed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="pendingRequests">0</div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
        </div>

        <!-- Account Information Card -->
        <div class="profile-card full-width">
            <h2 class="card-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Account Information
            </h2>
            <div class="info-item">
                <span class="info-label">Account Status</span>
                <span class="badge badge-success" id="accountStatus">Active</span>
            </div>
            <div class="info-item">
                <span class="info-label">Member Since</span>
                <span class="info-value" id="memberSince">Loading...</span>
            </div>
            <div class="info-item">
                <span class="info-label">Last Updated</span>
                <span class="info-value" id="lastUpdated">Loading...</span>
            </div>
            <div class="button-group">
                <button type="button" class="btn btn-primary" onclick="changePassword()">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Change Password
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteAccount()">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    
let currentUser = null;
let userId = null;

// Load user profile on page load
document.addEventListener('DOMContentLoaded', function() {
    userId = sessionStorage.getItem('userId');
    
    if (!userId) {
        window.location.href = '/login';
        return;
    }
    
    // Check Firebase Auth state
    auth.onAuthStateChanged((user) => {
        if (user) {
            // User is signed in with Firebase Auth
            console.log('User authenticated with Firebase:', user.uid);
            // Make sure sessionStorage userId matches Firebase Auth UID
            if (userId !== user.uid) {
                sessionStorage.setItem('userId', user.uid);
                userId = user.uid;
            }
            loadUserProfile();
            loadUserStatistics();
        } else {
            // User is not signed in with Firebase Auth
            console.log('User not authenticated with Firebase Auth');
            // Still load profile from database (for backward compatibility)
            // But password change won't work
            loadUserProfile();
            loadUserStatistics();
        }
    });
});

// Load user profile data
function loadUserProfile() {
    showLoading(true);
    
    database.ref('users/' + userId).once('value')
        .then(snapshot => {
            if (snapshot.exists()) {
                currentUser = snapshot.val();
                populateProfileData(currentUser);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Profile Not Found',
                    text: 'Unable to load your profile. Please try again.',
                    confirmButtonColor: '#667eea'
                });
            }
        })
        .catch(error => {
            console.error('Error loading profile:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load profile data.',
                confirmButtonColor: '#667eea'
            });
        })
        .finally(() => {
            showLoading(false);
        });
}

// Populate profile data in the form
function populateProfileData(user) {
    // Header
    const fullName = `${user.firstName || ''} ${user.lastName || ''}`.trim() || 'User';
    const initials = getInitials(fullName);
    
    document.getElementById('profileName').textContent = fullName;
    document.getElementById('profileEmail').textContent = user.email || '';
    document.getElementById('avatarInitials').textContent = initials;
    
    // Personal Info
    document.getElementById('firstName').value = user.firstName || '';
    document.getElementById('lastName').value = user.lastName || '';
    document.getElementById('email').value = user.email || '';
    document.getElementById('phone').value = user.phone || '';
    
    // Address Info - Only editable fields
    document.getElementById('zone').value = user.zone || '';
    document.getElementById('houseNumber').value = user.houseNumber || '';
    
    // Fixed address fields are already set in HTML
    
    // Account Info
    if (user.createdAt) {
        const createdDate = new Date(user.createdAt);
        document.getElementById('memberSince').textContent = createdDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
    
    if (user.updatedAt) {
        const updatedDate = new Date(user.updatedAt);
        document.getElementById('lastUpdated').textContent = updatedDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    } else {
        document.getElementById('lastUpdated').textContent = 'Never';
    }
}

// Get initials from name
function getInitials(name) {
    return name
        .split(' ')
        .map(word => word.charAt(0))
        .join('')
        .toUpperCase()
        .substring(0, 2);
}

// Handle personal info form submission
document.getElementById('personalInfoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const updates = {
        firstName: document.getElementById('firstName').value.trim(),
        lastName: document.getElementById('lastName').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        updatedAt: new Date().toISOString()
    };
    
    if (!updates.firstName || !updates.lastName) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please fill in all required fields.',
            confirmButtonColor: '#667eea'
        });
        return;
    }
    
    showLoading(true);
    
    database.ref('users/' + userId).update(updates)
        .then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Profile Updated!',
                text: 'Your personal information has been updated successfully.',
                confirmButtonColor: '#667eea',
                timer: 2000
            });
            loadUserProfile();
        })
        .catch(error => {
            console.error('Error updating profile:', error);
            Swal.fire({
                icon: 'error',
                title: 'Update Failed',
                text: 'Failed to update your profile. Please try again.',
                confirmButtonColor: '#667eea'
            });
        })
        .finally(() => {
            showLoading(false);
        });
});

// Handle address form submission
document.getElementById('addressForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const updates = {
        zone: document.getElementById('zone').value.trim(),
        houseNumber: document.getElementById('houseNumber').value.trim(),
        // Fixed address values
        barangay: 'Lagasit',
        city: 'San Quintin',
        province: 'Pangasinan',
        postalCode: '2444',
        updatedAt: new Date().toISOString()
    };
    
    if (!updates.zone || !updates.houseNumber) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please fill in both Zone and House Number.',
            confirmButtonColor: '#667eea'
        });
        return;
    }
    
    showLoading(true);
    
    database.ref('users/' + userId).update(updates)
        .then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Address Updated!',
                text: 'Your address information has been updated successfully.',
                confirmButtonColor: '#667eea',
                timer: 2000
            });
            loadUserProfile();
        })
        .catch(error => {
            console.error('Error updating address:', error);
            Swal.fire({
                icon: 'error',
                title: 'Update Failed',
                text: 'Failed to update your address. Please try again.',
                confirmButtonColor: '#667eea'
            });
        })
        .finally(() => {
            showLoading(false);
        });
});

// Load user statistics
function loadUserStatistics() {
    database.ref('document_requests').orderByChild('userId').equalTo(userId).once('value')
        .then(snapshot => {
            let total = 0;
            let completed = 0;
            let pending = 0;
            
            snapshot.forEach(childSnapshot => {
                const request = childSnapshot.val();
                total++;
                
                if (request.status === 'completed') {
                    completed++;
                } else if (request.status === 'pending') {
                    pending++;
                }
            });
            
            document.getElementById('totalRequests').textContent = total;
            document.getElementById('completedRequests').textContent = completed;
            document.getElementById('pendingRequests').textContent = pending;
        })
        .catch(error => {
            console.error('Error loading statistics:', error);
        });
}

// Change password function
function changePassword() {
    Swal.fire({
        title: 'Change Password',
        html: `
            <input type="password" id="currentPassword" class="swal2-input" placeholder="Current Password" style="font-size: 14px;">
            <input type="password" id="newPassword" class="swal2-input" placeholder="New Password (min 6)" style="font-size: 14px;">
            <input type="password" id="confirmPassword" class="swal2-input" placeholder="Confirm Password" style="font-size: 14px;">
        `,
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Change Password',
        preConfirm: () => {
            const current = document.getElementById('currentPassword').value;
            const newPass = document.getElementById('newPassword').value;
            const confirm = document.getElementById('confirmPassword').value;
            
            if (!current || !newPass || !confirm) {
                Swal.showValidationMessage('Please fill in all fields');
                return false;
            }
            
            if (newPass.length < 6) {
                Swal.showValidationMessage('New password must be at least 6 characters');
                return false;
            }
            
            if (newPass !== confirm) {
                Swal.showValidationMessage('New passwords do not match');
                return false;
            }
            
            return { current, newPass };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const currentPassword = result.value.current;
            const newPassword = result.value.newPass;
            
            // Show loading
            Swal.fire({
                title: 'Changing Password...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            // Get current user
            const user = auth.currentUser;
            
            if (!user) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Authentication Required',
                    html: `
                        <p>To change your password, you need to logout and login again.</p>
                        <p style="margin-top: 1rem; color: #6b7280; font-size: 0.875rem;">
                            This is required because you're using an older account format.
                        </p>
                    `,
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'Logout & Login Again',
                    showCancelButton: true,
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        sessionStorage.clear();
                        window.location.href = '/';
                    }
                });
                return;
            }
            
            // Re-authenticate user with current password
            const credential = firebase.auth.EmailAuthProvider.credential(
                user.email,
                currentPassword
            );
            
            user.reauthenticateWithCredential(credential)
                .then(() => {
                    // Update password
                    return user.updatePassword(newPassword);
                })
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Password Changed!',
                        text: 'Your password has been updated successfully.',
                        confirmButtonColor: '#667eea',
                        timer: 2500
                    });
                })
                .catch(error => {
                    console.error('Password change error:', error);
                    let errorMessage = 'Failed to change password.';
                    
                    if (error.code === 'auth/wrong-password') {
                        errorMessage = 'Current password is incorrect.';
                    } else if (error.code === 'auth/weak-password') {
                        errorMessage = 'New password is too weak. Use at least 6 characters.';
                    } else if (error.code === 'auth/requires-recent-login') {
                        errorMessage = 'Please logout and login again before changing your password.';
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
        }
    });
}

// Delete account function
function deleteAccount() {
    Swal.fire({
        title: 'Delete Account?',
        text: 'This action cannot be undone. All your data will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete my account',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Confirm Deletion',
                input: 'password',
                inputLabel: 'Enter your password to confirm',
                inputPlaceholder: 'Password',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Delete Account',
                preConfirm: (password) => {
                    if (!password) {
                        Swal.showValidationMessage('Password is required');
                        return false;
                    }
                    return password;
                }
            }).then((passwordResult) => {
                if (passwordResult.isConfirmed) {
                    const password = passwordResult.value;
                    
                    // Show loading
                    Swal.fire({
                        title: 'Deleting Account...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    
                    const user = auth.currentUser;
                    
                    if (!user) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Authentication Required',
                            html: `
                                <p>To delete your account, you need to logout and login again.</p>
                                <p style="margin-top: 1rem; color: #6b7280; font-size: 0.875rem;">
                                    This is required because you're using an older account format.
                                </p>
                            `,
                            confirmButtonColor: '#667eea',
                            confirmButtonText: 'Logout & Login Again',
                            showCancelButton: true,
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                sessionStorage.clear();
                                window.location.href = '/';
                            }
                        });
                        return;
                    }
                    
                    // Re-authenticate before deletion
                    const credential = firebase.auth.EmailAuthProvider.credential(
                        user.email,
                        password
                    );
                    
                    user.reauthenticateWithCredential(credential)
                        .then(() => {
                            // Delete user data from database first
                            return database.ref('users/' + userId).remove();
                        })
                        .then(() => {
                            // Delete user from authentication
                            return user.delete();
                        })
                        .then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Account Deleted',
                                text: 'Your account has been permanently deleted.',
                                confirmButtonColor: '#667eea',
                                allowOutsideClick: false
                            }).then(() => {
                                sessionStorage.clear();
                                window.location.href = '/';
                            });
                        })
                        .catch(error => {
                            console.error('Delete account error:', error);
                            let errorMessage = 'Failed to delete account.';
                            
                            if (error.code === 'auth/wrong-password') {
                                errorMessage = 'Incorrect password.';
                            } else if (error.code === 'auth/requires-recent-login') {
                                errorMessage = 'Please logout and login again before deleting your account.';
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
                }
            });
        }
    });
}

// Show/hide loading overlay
function showLoading(show) {
    const overlay = document.getElementById('loadingOverlay');
    if (show) {
        overlay.classList.add('active');
    } else {
        overlay.classList.remove('active');
    }
}
</script>

@endsection