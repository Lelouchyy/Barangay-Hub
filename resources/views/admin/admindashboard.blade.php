@extends('layouts.admindashboardlayout')

@section('content')
    <style>
/* Dashboard Styles with Enhanced Theme */
.dashboard-container {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
    animation: fadeInUp 0.6s ease-out;
}

/* Keyframe Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

.dashboard-header {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
    animation: slideInLeft 0.8s ease-out;
}

.dashboard-title {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.dashboard-subtitle {
    color: #666;
    font-size: 16px;
    margin: 0;
    opacity: 0;
    animation: fadeInUp 0.8s ease-out 0.2s forwards;
}

/* Enhanced Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #f0f0f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    animation: scaleIn 0.6s ease-out backwards;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }
.stat-card:nth-child(4) { animation-delay: 0.4s; }

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(33, 150, 243, 0.05), transparent);
    transition: left 0.5s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.stat-card:hover::before {
    left: 100%;
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.stat-label {
    color: #666;
    font-size: 14px;
    font-weight: 600;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 600;
    transition: transform 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
}

.projects-icon {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #1976d2;
}

.requests-icon {
    background: linear-gradient(135deg, #fff3e0, #ffe0b2);
    color: #f57c00;
}

.verify-icon {
    background: linear-gradient(135deg, #f3e5f5, #e1bee7);
    color: #7b1fa2;
}

.residents-icon {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #388e3c;
}

.stat-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-value {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-change {
    font-size: 14px;
    font-weight: 600;
    color: #666;
}

.view-btn {
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
    text-decoration: none;
    display: inline-block;
}

.view-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
}

/* Enhanced Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.content-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #f0f0f0;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    animation: slideInLeft 0.6s ease-out 0.5s backwards;
}

.content-card:nth-child(2) {
    animation: slideInRight 0.6s ease-out 0.5s backwards;
}

.content-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.card-header {
    padding: 24px 24px 0 24px;
    border-bottom: 1px solid #f0f0f0;
    margin-bottom: 0;
    padding-bottom: 20px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.card-title {
    display: flex;
    align-items: center;
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin: 0;
    position: relative;
    padding-left: 15px;
}

.card-title::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 20px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    border-radius: 2px;
}

.card-icon {
    margin-right: 12px;
    font-size: 20px;
    transition: transform 0.3s ease;
}

.content-card:hover .card-icon {
    transform: scale(1.1);
}

.card-content {
    padding: 24px;
}

/* Enhanced Project Progress Styles */
.project-item {
    margin-bottom: 32px;
    padding: 20px;
    border: 1px solid #f0f0f0;
    border-radius: 12px;
    background-color: #fafafa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.project-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(33, 150, 243, 0.05), transparent);
    transition: left 0.5s;
}

.project-item:hover {
    background-color: #f0f8ff;
    border-color: #2196f3;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.1);
}

.project-item:hover::before {
    left: 100%;
}

.project-item:last-child {
    margin-bottom: 0;
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.project-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.project-name {
    font-weight: 600;
    color: #333;
    font-size: 16px;
    transition: color 0.3s ease;
}

.project-item:hover .project-name {
    color: #2196f3;
}

.project-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.status-on-track {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #2e7d32;
    box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
}

.status-delayed {
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    color: #c62828;
    box-shadow: 0 2px 8px rgba(198, 40, 40, 0.2);
}

.status-complete {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #2e7d32;
    box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
}

.progress-bar {
    width: 100%;
    height: 8px;
    background-color: #f0f0f0;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 8px;
    position: relative;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #2196f3, #21cbf3);
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 2s infinite;
}

.progress-fill.complete {
    background: linear-gradient(90deg, #4caf50, #45a049);
}

.progress-text {
    font-size: 14px;
    color: #666;
    font-weight: 600;
}

/* Enhanced Recent Activities Styles */
.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 24px;
    padding: 16px;
    border-radius: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid transparent;
}

.activity-item:hover {
    background: linear-gradient(135deg, #f8f9ff, #f0f8ff);
    border-color: #2196f3;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(33, 150, 243, 0.1);
}

.activity-item:last-child {
    margin-bottom: 0;
}

.activity-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    transition: transform 0.3s ease;
}

.activity-item:hover .activity-icon {
    transform: scale(1.1);
}

.project-activity {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #1976d2;
}

.announcement-activity {
    background: linear-gradient(135deg, #fff3e0, #ffe0b2);
    color: #f57c00;
}

.completion-activity {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #388e3c;
}

.activity-content {
    flex: 1;
}

.activity-text {
    color: #333;
    font-weight: 500;
    margin-bottom: 4px;
    line-height: 1.4;
}

.activity-time {
    color: #666;
    font-size: 12px;
    font-weight: 600;
}

/* Verification Modal Styles */
.verification-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease-out;
}

.verification-modal.active {
    display: flex;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background: white;
    border-radius: 20px;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 24px 32px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.modal-title {
    font-size: 24px;
    font-weight: 700;
    color: #333;
    margin: 0;
}

.close-modal {
    background: none;
    border: none;
    font-size: 28px;
    color: #666;
    cursor: pointer;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.close-modal:hover {
    background: #f0f0f0;
    color: #333;
    transform: rotate(90deg);
}

.modal-body {
    padding: 32px;
}

.pending-accounts-list {
    display: grid;
    gap: 20px;
}

.account-card {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 16px;
    padding: 24px;
    transition: all 0.3s ease;
}

.account-card:hover {
    border-color: #2196f3;
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.15);
    transform: translateY(-2px);
}

.account-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 16px;
}

.account-info h4 {
    margin: 0 0 8px 0;
    font-size: 20px;
    font-weight: 600;
    color: #333;
}

.account-email {
    color: #666;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.pending-badge {
    background: linear-gradient(135deg, #fff3e0, #ffe0b2);
    color: #f57c00;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.account-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 20px;
    padding: 20px;
    background: white;
    border-radius: 12px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-label {
    font-size: 12px;
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
}

.detail-value {
    font-size: 15px;
    color: #333;
    font-weight: 500;
}

.id-image-preview {
    margin-top: 16px;
    padding: 16px;
    background: white;
    border-radius: 12px;
}

.id-image-preview img {
    width: 100%;
    max-width: 300px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.account-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.action-btn {
    padding: 10px 24px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.approve-btn {
    background: linear-gradient(135deg, #4caf50, #45a049);
    color: white;
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
}

.approve-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
}

.reject-btn {
    background: linear-gradient(135deg, #f44336, #e53935);
    color: white;
    box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
}

.reject-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(244, 67, 54, 0.4);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state-icon {
    font-size: 64px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.empty-state-text {
    font-size: 18px;
    font-weight: 500;
}

.loading-state {
    text-align: center;
    padding: 40px;
    color: #666;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        max-height: 95vh;
    }
    
    .modal-header, .modal-body {
        padding: 20px;
    }
    
    .account-details {
        grid-template-columns: 1fr;
    }
    
    .account-actions {
        flex-direction: column;
    }
    
    .action-btn {
        width: 100%;
        justify-content: center;
    }
}

.swal2-container{
    z-index: 9999 !important;
}
</style>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-subtitle">Welcome back! Here's an overview of your barangay.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Total Projects</span>
                    <div class="stat-icon projects-icon">📊</div>
                </div>
                <div class="stat-content">
                    <div>
                        <div class="stat-value" id="totalProjects">0</div>
                        <div class="stat-change" id="projectsChange">Loading...</div>
                    </div>
                    <a href="{{route('admin.project')}}" class="view-btn">View</a>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Pending Request</span>
                    <div class="stat-icon requests-icon">📄</div>
                </div>
                <div class="stat-content">
                    <div>
                        <div class="stat-value" id="pendingRequests">0</div>
                        <div class="stat-change" id="requestsChange">Document requests</div>
                    </div>
                    <a href="{{route('admin.request')}}" class="view-btn">View</a>
                </div>
            </div>

            <div class="stat-card" onclick="openVerificationModal()">
                <div class="stat-header">
                    <span class="stat-label">To Verify Accounts</span>
                    <div class="stat-icon verify-icon">✅</div>
                </div>
                <div class="stat-content">
                    <div>
                        <div class="stat-value" id="toVerifyAccounts">0</div>
                        <div class="stat-change" id="verifyChange">Pending verification</div>
                    </div>
                    <button class="view-btn">View</button>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Registered Residents</span>
                    <div class="stat-icon residents-icon">👥</div>
                </div>
                <div class="stat-content">
                    <div>
                        <div class="stat-value" id="registeredResidents">0</div>
                        <div class="stat-change" id="residentsChange">Loading...</div>
                    </div>
                    <a href="{{route('admin.residents')}}" class="view-btn">View</a>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <span class="card-icon">📊</span>
                        Project Progress
                    </h3>
                </div>
                <div class="card-content" id="projectProgressContent">
                    <div class="loading-state">Loading project data...</div>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <span class="card-icon">🕒</span>
                        Recent Activities
                    </h3>
                </div>
                <div class="card-content" id="recentActivitiesContent">
                    <div class="loading-state">Loading recent activities...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="verification-modal" id="verificationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Account Verification</h2>
                <button class="close-modal" onclick="closeVerificationModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="pendingAccountsList" class="pending-accounts-list">
                    <div class="loading-state">Loading pending accounts...</div>
                </div>
            </div>
        </div>
    </div>


    <script>

let projectsData = {};
let announcementsData = {};
let usersData = {};
let pendingUsers = {};
let approvedUsers = {};
let documentRequests = {};

document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    
    setTimeout(() => {
        Swal.fire({
            title: 'Welcome to Dashboard!',
            text: 'Here\'s your barangay overview.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }, 800);
});

function loadDashboardData() {
    Promise.all([
        loadProjects(),
        loadAnnouncements(),
        loadUsers(),
        loadDocumentRequests()
    ]).then(() => {
        updateStatsCards();
        updateProjectProgress();
        updateRecentActivities();
    }).catch(error => {
        console.error('Error loading dashboard data:', error);
        handleLoadError(error);
    });
}

function loadProjects() {
    return new Promise((resolve, reject) => {
        database.ref('projects').once('value')
            .then(snapshot => {
                projectsData = snapshot.val() || {};
                resolve();
            })
            .catch(reject);
    });
}

function loadAnnouncements() {
    return new Promise((resolve, reject) => {
        database.ref('announcements').once('value')
            .then(snapshot => {
                announcementsData = snapshot.val() || {};
                resolve();
            })
            .catch(reject);
    });
}

function loadUsers() {
    return new Promise((resolve, reject) => {
        database.ref('users').once('value')
            .then(snapshot => {
                usersData = snapshot.val() || {};
                
                // Separate pending and approved users
                pendingUsers = {};
                approvedUsers = {};
                
                Object.entries(usersData).forEach(([userId, user]) => {
                    if (user.accountStatus === 'pending' && user.role === 'user') {
                        pendingUsers[userId] = user;
                    } else if (user.accountStatus === 'approved' && user.role === 'user') {
                        approvedUsers[userId] = user;
                    }
                });
                
                resolve();
            })
            .catch(reject);
    });
}

function loadDocumentRequests() {
    return new Promise((resolve, reject) => {
        database.ref('document_requests').once('value')
            .then(snapshot => {
                documentRequests = snapshot.val() || {};
                resolve();
            })
            .catch(reject);
    });
}

function updateStatsCards() {
    const stats = calculateDashboardStats();
    
    document.getElementById('totalProjects').textContent = stats.totalProjects;
    document.getElementById('projectsChange').textContent = `${stats.completedProjects} completed`;
    
    document.getElementById('registeredResidents').textContent = stats.approvedUsers;
    document.getElementById('residentsChange').textContent = `Total residents`;
    
    document.getElementById('toVerifyAccounts').textContent = stats.pendingUsers;
    document.getElementById('verifyChange').textContent = stats.pendingUsers > 0 ? 'Pending verification' : 'All verified';
    
    document.getElementById('pendingRequests').textContent = stats.pendingRequests;
}

function calculateDashboardStats() {
    const totalProjects = Object.keys(projectsData).length;
    const completedProjects = Object.values(projectsData).filter(p => p.status === 'completed').length;
    const pendingUsersCount = Object.keys(pendingUsers).length;
    const approvedUsersCount = Object.keys(approvedUsers).length;
    const pendingRequestsCount = Object.values(documentRequests).filter(req => req.status === 'pending').length;
    
    return {
        totalProjects,
        completedProjects,
        pendingUsers: pendingUsersCount,
        approvedUsers: approvedUsersCount,
        pendingRequests: pendingRequestsCount
    };
}

function openVerificationModal() {
    const modal = document.getElementById('verificationModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    loadPendingAccounts();
}

function closeVerificationModal() {
    const modal = document.getElementById('verificationModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

function loadPendingAccounts() {
    const container = document.getElementById('pendingAccountsList');
    
    if (Object.keys(pendingUsers).length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <div class="empty-state-text">No pending accounts to verify</div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = '';
    
    Object.entries(pendingUsers).forEach(([userId, user]) => {
        const accountCard = createAccountCard(userId, user);
        container.appendChild(accountCard);
    });
}

function createAccountCard(userId, user) {
    const card = document.createElement('div');
    card.className = 'account-card';
    card.id = `account-${userId}`;
    
    const fullName = `${user.firstName || ''} ${user.middleName || ''} ${user.lastName || ''}`.trim();
    const suffix = user.suffix ? ` ${user.suffix}` : '';
    const displayName = fullName + suffix;
    
    const idImageHtml = user.idImage ? `
        <div class="id-image-preview">
            <div class="detail-label">ID Document (${user.idType || 'ID'})</div>
            <img src="${escapeHtml(user.idImage)}" alt="ID Image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'%3E%3Crect fill=\'%23f0f0f0\' width=\'300\' height=\'200\'/%3E%3Ctext fill=\'%23999\' x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' font-family=\'sans-serif\' font-size=\'16\'%3EImage not available%3C/text%3E%3C/svg%3E'">
        </div>
    ` : '';
    
    card.innerHTML = `
        <div class="account-header">
            <div class="account-info">
                <h4>${escapeHtml(displayName)}</h4>
                <div class="account-email">📧 ${escapeHtml(user.email || 'N/A')}</div>
            </div>
            <span class="pending-badge">Pending</span>
        </div>
        
        <div class="account-details">
            <div class="detail-item">
                <span class="detail-label">First Name</span>
                <span class="detail-value">${escapeHtml(user.firstName || 'N/A')}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Middle Name</span>
                <span class="detail-value">${escapeHtml(user.middleName || 'N/A')}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Last Name</span>
                <span class="detail-value">${escapeHtml(user.lastName || 'N/A')}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">ID Type</span>
                <span class="detail-value">${escapeHtml(user.idType || 'N/A')}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Registration Date</span>
                <span class="detail-value">${user.createdAt ? formatDate(user.createdAt) : 'N/A'}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Verification Submitted</span>
                <span class="detail-value">${user.verificationSubmittedAt ? formatDate(user.verificationSubmittedAt) : 'N/A'}</span>
            </div>
        </div>
        
        ${idImageHtml}
        
        <div class="account-actions">
            <button class="action-btn reject-btn" onclick="rejectAccount('${userId}', '${escapeHtml(displayName)}')">
                ❌ Reject
            </button>
            <button class="action-btn approve-btn" onclick="approveAccount('${userId}', '${escapeHtml(displayName)}')">
                ✅ Approve
            </button>
        </div>
    `;
    
    return card;
}

async function approveAccount(userId, fullName) {
    const result = await Swal.fire({
        title: 'Approve Account?',
        html: `Are you sure you want to approve<br><strong>${fullName}</strong>'s account?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4caf50',
        cancelButtonColor: '#666',
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel'
    });
    
    if (result.isConfirmed) {
        try {
            Swal.fire({
                title: 'Processing...',
                text: 'Approving account',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const userSnapshot = await database.ref(`users/${userId}`).once('value');
            const userData = userSnapshot.val();
            
            if (!userData) {
                throw new Error('User data not found');
            }
            
            // Update user status to approved
            await database.ref(`users/${userId}`).update({
                accountStatus: 'approved',
                approvedAt: new Date().toISOString(),
                approvedBy: 'admin'
            });
            
            // Update local data
            delete pendingUsers[userId];
            approvedUsers[userId] = {
                ...userData,
                accountStatus: 'approved',
                approvedAt: new Date().toISOString()
            };
            
            // Update stats
            updateStatsCards();
            
            // Remove card from UI with animation
            const card = document.getElementById(`account-${userId}`);
            if (card) {
                card.style.transition = 'all 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateX(100px)';
                setTimeout(() => {
                    card.remove();
                    
                    if (Object.keys(pendingUsers).length === 0) {
                        loadPendingAccounts();
                    }
                }, 300);
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Account Approved!',
                html: `<strong>${fullName}</strong> has been successfully approved.`,
                timer: 3000,
                showConfirmButton: false
            });
            
        } catch (error) {
            console.error('Error approving account:', error);
            Swal.fire({
                icon: 'error',
                title: 'Approval Failed',
                text: `Error: ${error.message}`,
                confirmButtonColor: '#2196f3'
            });
        }
    }
}

async function rejectAccount(userId, fullName) {
    const result = await Swal.fire({
        title: 'Reject Account?',
        html: `Are you sure you want to reject<br><strong>${fullName}</strong>'s account?<br><br><small style="color: #f44336;">This action will change the account status to rejected.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f44336',
        cancelButtonColor: '#666',
        confirmButtonText: 'Yes, Reject',
        cancelButtonText: 'Cancel',
        input: 'textarea',
        inputPlaceholder: 'Optional: Enter rejection reason...',
        inputAttributes: {
            'aria-label': 'Rejection reason'
        }
    });
    
    if (result.isConfirmed) {
        try {
            Swal.fire({
                title: 'Processing...',
                text: 'Rejecting account',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const rejectionReason = result.value || 'No reason provided';
            
            // Update user status to rejected
            await database.ref(`users/${userId}`).update({
                accountStatus: 'rejected',
                rejectedAt: new Date().toISOString(),
                rejectedBy: 'admin',
                rejectionReason: rejectionReason
            });
            
            // Update local data
            delete pendingUsers[userId];
            
            // Update stats
            updateStatsCards();
            
            // Remove card from UI with animation
            const card = document.getElementById(`account-${userId}`);
            if (card) {
                card.style.transition = 'all 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateX(-100px)';
                setTimeout(() => {
                    card.remove();
                    
                    if (Object.keys(pendingUsers).length === 0) {
                        loadPendingAccounts();
                    }
                }, 300);
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Account Rejected',
                html: `<strong>${fullName}</strong>'s account has been rejected.`,
                timer: 3000,
                showConfirmButton: false
            });
            
        } catch (error) {
            console.error('Error rejecting account:', error);
            Swal.fire({
                icon: 'error',
                title: 'Rejection Failed',
                text: `Error: ${error.message}`,
                confirmButtonColor: '#2196f3'
            });
        }
    }
}

function updateProjectProgress() {
    const projectProgressContent = document.getElementById('projectProgressContent');
    
    if (Object.keys(projectsData).length === 0) {
        projectProgressContent.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;">No projects found.</div>';
        return;
    }
    
    const topProjects = Object.entries(projectsData)
        .sort(([,a], [,b]) => (b.progress || 0) - (a.progress || 0))
        .slice(0, 4);
    
    projectProgressContent.innerHTML = '';
    
    topProjects.forEach(([projectId, project]) => {
        const projectItem = document.createElement('div');
        projectItem.className = 'project-item';
        
        const status = getProjectDisplayStatus(project.status, project.progress);
        const progress = project.progress || 0;
        
        projectItem.innerHTML = `
            <div class="project-header">
                <div class="project-info">
                    <span class="project-name">${escapeHtml(project.title)}</span>
                    <span class="project-status ${status.class}">${status.text}</span>
                </div>
            </div>
            <div class="progress-bar">
                <div class="progress-fill ${progress >= 100 ? 'complete' : ''}" style="width: ${Math.min(progress, 100)}%"></div>
            </div>
            <span class="progress-text">${progress}% complete</span>
        `;
        
        projectProgressContent.appendChild(projectItem);
    });
}

function getProjectDisplayStatus(status, progress) {
    if (progress >= 100 || status === 'completed') {
        return { class: 'status-complete', text: 'Complete' };
    } else if (status === 'delayed') {
        return { class: 'status-delayed', text: 'Delayed' };
    } else if (status === 'ongoing' || status === 'planning') {
        return { class: 'status-on-track', text: 'On Track' };
    } else {
        return { class: 'status-on-track', text: 'Active' };
    }
}

function updateRecentActivities() {
    const recentActivitiesContent = document.getElementById('recentActivitiesContent');
    const activities = generateRecentActivities();
    
    if (activities.length === 0) {
        recentActivitiesContent.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;">No recent activities.</div>';
        return;
    }
    
    recentActivitiesContent.innerHTML = '';
    
    activities.slice(0, 4).forEach(activity => {
        const activityItem = document.createElement('div');
        activityItem.className = 'activity-item';
        
        activityItem.innerHTML = `
            <div class="activity-icon ${activity.iconClass}">${activity.icon}</div>
            <div class="activity-content">
                <div class="activity-text">${activity.text}</div>
                <div class="activity-time">${activity.time}</div>
            </div>
        `;
        
        recentActivitiesContent.appendChild(activityItem);
    });
}

function generateRecentActivities() {
    const activities = [];
    
    // Project activities
    Object.values(projectsData).forEach(project => {
        if (project.updated_at) {
            const timeAgo = getTimeAgo(project.updated_at);
            if (project.progress >= 100 || project.status === 'completed') {
                activities.push({
                    text: `${project.title} project marked as complete`,
                    time: timeAgo,
                    icon: '✅',
                    iconClass: 'completion-activity',
                    timestamp: new Date(project.updated_at)
                });
            } else if (project.progress > 0) {
                activities.push({
                    text: `${project.title} project updated to ${project.progress}% completion`,
                    time: timeAgo,
                    icon: '📊',
                    iconClass: 'project-activity',
                    timestamp: new Date(project.updated_at)
                });
            }
        }
    });
    
    // Announcement activities
    Object.values(announcementsData).forEach(announcement => {
        if (announcement.created_at) {
            activities.push({
                text: `New announcement posted: ${announcement.title}`,
                time: getTimeAgo(announcement.created_at),
                icon: '📢',
                iconClass: 'announcement-activity',
                timestamp: new Date(announcement.created_at)
            });
        }
    });
    
    // Approved user activities
    Object.values(approvedUsers).forEach(user => {
        if (user.approvedAt) {
            const fullName = `${user.firstName} ${user.lastName}`;
            activities.push({
                text: `User account approved: ${fullName}`,
                time: getTimeAgo(user.approvedAt),
                icon: '✅',
                iconClass: 'completion-activity',
                timestamp: new Date(user.approvedAt)
            });
        }
    });
    
    // Pending user activities
    Object.values(pendingUsers).forEach(user => {
        if (user.verificationSubmittedAt) {
            const fullName = `${user.firstName} ${user.lastName}`;
            activities.push({
                text: `New account pending verification: ${fullName}`,
                time: getTimeAgo(user.verificationSubmittedAt),
                icon: '⏳',
                iconClass: 'announcement-activity',
                timestamp: new Date(user.verificationSubmittedAt)
            });
        }
    });
    
    return activities
        .sort((a, b) => b.timestamp - a.timestamp)
        .filter(activity => {
            const daysDiff = (new Date() - activity.timestamp) / (1000 * 60 * 60 * 24);
            return daysDiff <= 7;
        });
}

function getTimeAgo(dateString) {
    const now = new Date();
    const date = new Date(dateString);
    const diffMs = now - date;
    const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
    const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
    const diffMinutes = Math.floor(diffMs / (1000 * 60));
    
    if (diffDays > 0) {
        return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    } else if (diffHours > 0) {
        return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    } else if (diffMinutes > 0) {
        return `${diffMinutes} minute${diffMinutes > 1 ? 's' : ''} ago`;
    } else {
        return 'Just now';
    }
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
}

function handleLoadError(error) {
    if (error.code === 'PERMISSION_DENIED') {
        Swal.fire({
            icon: 'error',
            title: 'Permission Denied',
            text: 'Please check your Firebase database rules.',
            confirmButtonColor: '#2196f3'
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: `Failed to load dashboard data: ${error.message}`,
            confirmButtonColor: '#2196f3'
        });
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('verificationModal');
    if (event.target === modal) {
        closeVerificationModal();
    }
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('verificationModal');
        if (modal.classList.contains('active')) {
            closeVerificationModal();
        }
    }
});
</script>
@endsection