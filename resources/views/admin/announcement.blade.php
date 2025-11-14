@extends('layouts.admindashboardlayout')

@section('content')
<div class="announcements-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Announcements</h1>
            <p class="page-subtitle">Create and manage public announcements for the community.</p>
        </div>
        <button class="create-announcement-btn" id="createAnnouncementBtn">
            <span class="btn-icon">+</span>
            Create Announcement
        </button>
    </div>

    <!-- Search and Stats Section -->
    <div class="search-stats-section">
        <div class="search-container">
            <h3 class="section-title">Search Announcements</h3>
            <div class="search-input-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" class="search-input" placeholder="Search announcements..." id="searchInput">
            </div>
        </div>
        
        <div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon green">📄</div>
        <div class="stat-content">
            <div class="stat-title">Total</div>
            <div class="stat-number" id="totalCount">0</div>
            <div class="stat-subtitle">All announcements</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon blue">📢</div>
        <div class="stat-content">
            <div class="stat-title">Published</div>
            <div class="stat-number" id="publishedCount">0</div>
            <div class="stat-subtitle">Active announcements</div>
        </div>
    </div>
</div>
    </div>

    <!-- Announcements List -->
    <div class="announcements-list" id="announcementsList">
    <div class="loading-state" style="text-align: center; padding: 40px; color: #666;">
        Loading announcements...
    </div>
</div>
</div>

<!-- Create Announcement Modal -->
<div class="modal-overlay" id="createAnnouncementModal">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Create New Announcement</h2>
            <button class="modal-close" id="closeModal">×</button>
        </div>
        <div class="modal-subtitle">Share important information with the community.</div>
        
        <div class="modal-body">
            <form id="createAnnouncementForm">
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="announcementTitle" class="form-label">Title</label>
                        <input type="text" id="announcementTitle" name="title" class="form-input" placeholder="Enter announcement title" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="announcementContent" class="form-label">Content</label>
                        <textarea id="announcementContent" name="content" class="form-textarea" placeholder="Write your announcement content here..." rows="6" required></textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="announcementPriority" class="form-label">Priority</label>
                        <select id="announcementPriority" name="priority" class="form-select" required>
                            <option value="medium">Medium Priority</option>
                            <option value="low">Low Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="announcementStatus" class="form-label">Status</label>
                        <select id="announcementStatus" name="status" class="form-select" required>
                            <option value="">Select status</option>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
            <button type="submit" form="createAnnouncementForm" class="btn-primary">Create Announcement</button>
        </div>
    </div>
</div>
<!-- Edit Announcement Modal -->
<div class="modal-overlay" id="editAnnouncementModal">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Edit Announcement</h2>
            <button class="modal-close" id="closeEditModal">×</button>
        </div>
        <div class="modal-subtitle">Update announcement status and details.</div>
        
        <div class="modal-body">
            <form id="editAnnouncementForm">
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="editAnnouncementTitle" class="form-label">Title</label>
                        <input type="text" id="editAnnouncementTitle" name="title" class="form-input" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="editAnnouncementContent" class="form-label">Content</label>
                        <textarea id="editAnnouncementContent" name="content" class="form-textarea" rows="4" readonly></textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editAnnouncementPriority" class="form-label">Priority</label>
                        <select id="editAnnouncementPriority" name="priority" class="form-select" required>
                            <option value="low">Low Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editAnnouncementStatus" class="form-label">Status</label>
                        <select id="editAnnouncementStatus" name="status" class="form-select" required>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="cancelEditBtn">Cancel</button>
            <button type="submit" form="editAnnouncementForm" class="btn-primary">Update Announcement</button>
        </div>
    </div>
</div>

<style>
/* Announcements Page Styles with Enhanced Theme */
.announcements-container {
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

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

/* Enhanced Page Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
    animation: slideInLeft 0.8s ease-out;
}

.header-content {
    flex: 1;
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.page-subtitle {
    color: #666;
    font-size: 16px;
    margin: 0;
    opacity: 0;
    animation: fadeInUp 0.8s ease-out 0.2s forwards;
}

.create-announcement-btn {
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
    animation: slideInRight 0.8s ease-out;
    position: relative;
    overflow: hidden;
}

.create-announcement-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.create-announcement-btn:hover::before {
    left: 100%;
}

.create-announcement-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
}

.create-announcement-btn:active {
    transform: translateY(0);
    animation: pulse 0.3s ease-out;
}

.btn-icon {
    font-size: 16px;
    font-weight: bold;
    transition: transform 0.3s ease;
}

.create-announcement-btn:hover .btn-icon {
    transform: rotate(90deg);
}

/* Enhanced Search and Stats Section */
.search-stats-section {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 30px;
    margin-bottom: 30px;
    align-items: start;
}

.search-container {
    background: white;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
    animation: scaleIn 0.6s ease-out 0.1s backwards;
    transition: all 0.3s ease;
}

.search-container:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
    position: relative;
    padding-left: 15px;
}

.section-title::before {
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

.search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 16px;
    color: #666;
    font-size: 16px;
    z-index: 1;
    transition: all 0.3s ease;
}

.search-input {
    width: 100%;
    min-width: 300px;
    padding: 12px 16px 12px 48px;
    border: 1px solid #ddd;
    border-radius: 12px;
    font-size: 14px;
    outline: none;
    background-color: #f8f9fa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.search-input:focus {
    border-color: #2196f3;
    background-color: white;
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
    transform: translateY(-1px);
}

.search-input:focus + .search-icon {
    color: #2196f3;
    transform: scale(1.1);
}

.stats-container {
    display: flex;
    gap: 20px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 200px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    animation: scaleIn 0.6s ease-out backwards;
    position: relative;
    overflow: hidden;
}

.stat-card:nth-child(1) { animation-delay: 0.2s; }
.stat-card:nth-child(2) { animation-delay: 0.3s; }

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

.stat-icon.blue {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #1976d2;
}

.stat-icon.green {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #388e3c;
}

.stat-content {
    flex: 1;
}

.stat-title {
    font-size: 14px;
    color: #666;
    margin-bottom: 4px;
    font-weight: 600;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 2px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-subtitle {
    font-size: 12px;
    color: #999;
    font-weight: 500;
}

/* Enhanced Announcements List */
.announcements-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    animation: slideInLeft 0.6s ease-out 0.4s backwards;
}

.announcement-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #f0f0f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: fadeInUp 0.6s ease-out forwards;
}

.announcement-card:nth-child(even) {
    animation-delay: 0.1s;
}

.announcement-card:nth-child(odd) {
    animation-delay: 0.05s;
}

.announcement-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(33, 150, 243, 0.05), transparent);
    transition: left 0.5s;
}

.announcement-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.announcement-card:hover::before {
    left: 100%;
}

.announcement-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.announcement-title-section {
    flex: 1;
    display: flex;
    align-items: flex-start;
    gap: 16px;
}

.announcement-title {
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin: 0;
    line-height: 1.3;
    transition: color 0.3s ease;
}

.announcement-card:hover .announcement-title {
    color: #2196f3;
}

.announcement-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 2px;
}

.priority-badge,
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.priority-badge::before,
.status-badge::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.priority-badge:hover::before,
.status-badge:hover::before {
    left: 100%;
}

.priority-badge.high-priority {
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    color: #c62828;
    box-shadow: 0 2px 8px rgba(198, 40, 40, 0.2);
}

.priority-badge.medium-priority {
    background: linear-gradient(135deg, #fff3e0, #ffe0b2);
    color: #f57c00;
    box-shadow: 0 2px 8px rgba(245, 124, 0, 0.2);
}

.priority-badge.low-priority {
    background: linear-gradient(135deg, #f3e5f5, #e1bee7);
    color: #7b1fa2;
    box-shadow: 0 2px 8px rgba(123, 31, 162, 0.2);
}

.status-badge.published {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #2e7d32;
    box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
}

.status-badge.draft {
    background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    color: #616161;
    box-shadow: 0 2px 8px rgba(97, 97, 97, 0.2);
}

.status-badge.archived {
    background: linear-gradient(135deg, #e0e0e0, #bdbdbd);
    color: #424242;
    box-shadow: 0 2px 8px rgba(66, 66, 66, 0.2);
}

.announcement-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transition: all 0.3s ease;
    transform: translate(-50%, -50%);
}

.action-btn:hover::before {
    width: 100%;
    height: 100%;
}

.edit-btn {
    background: linear-gradient(135deg, #fff3e0, #ffe0b2);
    color: #f57c00;
}

.edit-btn:hover {
    background: linear-gradient(135deg, #ffe0b2, #ffcc80);
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 4px 12px rgba(245, 124, 0, 0.3);
}

.delete-btn {
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    color: #d32f2f;
}

.delete-btn:hover {
    background: linear-gradient(135deg, #ffcdd2, #ef9a9a);
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
}

.announcement-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.meta-item {
    font-size: 14px;
    color: #666;
    font-weight: 500;
}

.announcement-content {
    color: #555;
    line-height: 1.6;
}

.announcement-content p {
    margin: 0;
}

/* Enhanced Modal Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(4px);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.modal-overlay.active {
    display: flex;
    opacity: 1;
}

.modal-container {
    background: white;
    border-radius: 20px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    transform: scale(0.7) translateY(-50px);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modal-overlay.active .modal-container {
    transform: scale(1) translateY(0);
}

.modal-header {
    padding: 24px 24px 8px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.modal-title {
    font-size: 24px;
    font-weight: 600;
    color: #333;
    margin: 0;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.modal-subtitle {
    padding: 0 24px 16px 24px;
    color: #666;
    font-size: 14px;
    border-bottom: 1px solid #f0f0f0;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.modal-close {
    width: 32px;
    height: 32px;
    border: none;
    background: #f5f5f5;
    border-radius: 50%;
    font-size: 18px;
    color: #666;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-close:hover {
    background: #e0e0e0;
    color: #333;
    transform: rotate(90deg) scale(1.1);
}

.modal-body {
    padding: 24px;
    max-height: 60vh;
    overflow-y: auto;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    animation: slideInLeft 0.6s ease-out backwards;
}

.form-row:nth-child(even) {
    animation: slideInRight 0.6s ease-out backwards;
}

.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    flex: 1 1 100%;
}

.form-label {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    position: relative;
    padding-left: 12px;
}

.form-label::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 12px;
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    border-radius: 2px;
}

.form-input,
.form-select,
.form-textarea {
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 12px;
    font-size: 14px;
    outline: none;
    background-color: #f8f9fa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-family: inherit;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    border-color: #2196f3;
    background-color: white;
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
    transform: translateY(-1px);
}

.form-textarea {
    resize: vertical;
    min-height: 120px;
}

.modal-footer {
    padding: 16px 24px 24px 24px;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    border-top: 1px solid #f0f0f0;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.btn-primary,
.btn-secondary {
    padding: 12px 24px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #2196f3, #21cbf3);
    color: white;
    box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    color: #666;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #e0e0e0, #d0d0d0);
    color: #333;
    transform: translateY(-1px);
}

/* Loading State */
.loading-state {
    text-align: center;
    padding: 40px;
    color: #666;
    position: relative;
}

.loading-state::after {
    content: '';
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 4px;
    background: linear-gradient(90deg, #2196f3, #21cbf3);
    border-radius: 2px;
    animation: shimmer 1.5s infinite;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .search-stats-section {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .stats-container {
        justify-content: stretch;
    }
    
    .stat-card {
        flex: 1;
        min-width: auto;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: 20px;
        align-items: stretch;
    }
    
    .announcements-container {
        padding: 15px;
    }
    
    .search-container {
        padding: 20px;
    }
    
    .search-input {
        min-width: auto;
    }
    
    .stats-container {
        flex-direction: column;
        gap: 16px;
    }
    
    .announcement-header {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .announcement-actions {
        justify-content: flex-end;
    }
    
    .announcement-meta {
        flex-direction: column;
        gap: 8px;
    }
    
    .modal-container {
        width: 95%;
        margin: 20px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .modal-footer {
        flex-direction: column-reverse;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .announcement-badges {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
}
</style>

<!-- Load Firebase v8 SDK -->
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

<!-- Add SweetAlert2 CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Firebase Config
const firebaseConfig = {
    apiKey: "AIzaSyC16Iu43RvCJuhE-xV5tq7CAWYbVvub1tw",
    authDomain: "budgettracker-fb865.firebaseapp.com",
    databaseURL: "https://budgettracker-fb865-default-rtdb.firebaseio.com",
    projectId: "budgettracker-fb865",
    storageBucket: "budgettracker-fb865.firebasestorage.app",
    messagingSenderId: "720377155501",
    appId: "1:720377155501:web:cd6e163ba2e25f07cbdb24"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);
const database = firebase.database();

// Global variables
let allAnnouncements = {};
let filteredAnnouncements = {};
let currentEditingAnnouncementId = null;

document.addEventListener('DOMContentLoaded', function() {
    const createAnnouncementBtn = document.getElementById('createAnnouncementBtn');
    const createAnnouncementModal = document.getElementById('createAnnouncementModal');
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const createAnnouncementForm = document.getElementById('createAnnouncementForm');
    const searchInput = document.getElementById('searchInput');

    // Load announcements on page load
    loadAnnouncements();

    setupEditModalEventListeners();
    // Modal functionality
    function openModal() {
        createAnnouncementModal.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            document.getElementById('announcementTitle').focus();
        }, 300);
    }

    function closeModalFunc() {
        createAnnouncementModal.classList.remove('active');
        document.body.style.overflow = '';
        createAnnouncementForm.reset();
    }

    // Event listeners for modal
    createAnnouncementBtn.addEventListener('click', openModal);
    closeModal.addEventListener('click', closeModalFunc);
    cancelBtn.addEventListener('click', closeModalFunc);

    // Close modal when clicking overlay
    createAnnouncementModal.addEventListener('click', function(e) {
        if (e.target === createAnnouncementModal) {
            closeModalFunc();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && createAnnouncementModal.classList.contains('active')) {
            closeModalFunc();
        }
    });

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        filterAnnouncements(searchTerm);
    });

    // Form submission
    createAnnouncementForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(createAnnouncementForm);
        const announcementData = {
            title: formData.get('title').trim(),
            content: formData.get('content').trim(),
            priority: formData.get('priority'),
            status: formData.get('status'),
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString(),
        };

        // Basic validation
        if (!announcementData.title || !announcementData.content || !announcementData.status) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Information',
                text: 'Please fill in all required fields.',
                confirmButtonColor: '#2196f3'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Creating Announcement...',
            text: 'Please wait while we save your announcement.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Save to Firebase
        const announcementsRef = database.ref('announcements');
        announcementsRef.push(announcementData)
            .then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Announcement Created!',
                    text: 'Your announcement has been created successfully.',
                    confirmButtonColor: '#2196f3',
                    timer: 3000,
                    timerProgressBar: true
                });
                closeModalFunc();
            })
            .catch((error) => {
                console.error('Error creating announcement:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Creation Failed',
                    text: 'Failed to create announcement. Please try again.',
                    confirmButtonColor: '#d32f2f'
                });
            });
    });

    // Show welcome message
    setTimeout(() => {
        Swal.fire({
            title: 'Announcements Ready!',
            text: 'Manage your community announcements here.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }, 800);
});

// Load announcements from Firebase
function loadAnnouncements() {
    const announcementsRef = database.ref('announcements');
    
    // Show loading animation
    showLoadingState();
    
    announcementsRef.on('value', (snapshot) => {
        if (snapshot.exists()) {
            allAnnouncements = snapshot.val();
            filteredAnnouncements = { ...allAnnouncements };
            displayAnnouncements(filteredAnnouncements);
            updateStats();
        } else {
            allAnnouncements = {};
            filteredAnnouncements = {};
            displayNoAnnouncements();
            updateStats();
        }
    }, (error) => {
        console.error('Error loading announcements:', error);
        handleLoadError(error);
    });
}
// Setup edit modal event listeners
function setupEditModalEventListeners() {
    const editAnnouncementModal = document.getElementById('editAnnouncementModal');
    const closeEditModal = document.getElementById('closeEditModal');
    const cancelEditBtn = document.getElementById('cancelEditBtn');
    const editAnnouncementForm = document.getElementById('editAnnouncementForm');

    function closeEditModalFunc() {
        editAnnouncementModal.classList.remove('active');
        document.body.style.overflow = '';
        editAnnouncementForm.reset();
        currentEditingAnnouncementId = null;
    }

    // Event listeners for edit modal
    closeEditModal.addEventListener('click', closeEditModalFunc);
    cancelEditBtn.addEventListener('click', closeEditModalFunc);

    // Close modal when clicking overlay
    editAnnouncementModal.addEventListener('click', function(e) {
        if (e.target === editAnnouncementModal) {
            closeEditModalFunc();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && editAnnouncementModal.classList.contains('active')) {
            closeEditModalFunc();
        }
    });

    // Form submission for edit
    editAnnouncementForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!currentEditingAnnouncementId) return;

        const formData = new FormData(editAnnouncementForm);
        const updateData = {
            priority: formData.get('priority'),
            status: formData.get('status'),
            updated_at: new Date().toISOString()
        };

        // Show loading
        Swal.fire({
            title: 'Updating Announcement...',
            text: 'Please wait while we update the announcement.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Update in Firebase
        const announcementRef = database.ref(`announcements/${currentEditingAnnouncementId}`);
        announcementRef.update(updateData)
            .then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Announcement has been updated successfully.',
                    confirmButtonColor: '#2196f3',
                    timer: 2000,
                    timerProgressBar: true
                });
                closeEditModalFunc();
            })
            .catch((error) => {
                console.error('Error updating announcement:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: 'Failed to update announcement. Please try again.',
                    confirmButtonColor: '#d32f2f'
                });
            });
    });
}
// Show loading state
function showLoadingState() {
    const announcementsList = document.getElementById('announcementsList');
    announcementsList.innerHTML = `
        <div class="loading-state" style="text-align: center; padding: 40px; color: #666;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                <div class="loading-spinner"></div>
                Loading announcements...
            </div>
        </div>
    `;
    
    // Add loading spinner styles
    if (!document.querySelector('#loading-styles')) {
        const style = document.createElement('style');
        style.id = 'loading-styles';
        style.textContent = `
            .loading-spinner {
                width: 20px;
                height: 20px;
                border: 2px solid #f3f3f3;
                border-top: 2px solid #2196f3;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    }
}

// Display announcements
function displayAnnouncements(announcements) {
    const announcementsList = document.getElementById('announcementsList');
    
    if (Object.keys(announcements).length === 0) {
        displayNoAnnouncements();
        return;
    }

    announcementsList.innerHTML = '';

    // Sort announcements by created_at (newest first)
    const sortedAnnouncements = Object.entries(announcements)
        .sort(([,a], [,b]) => new Date(b.created_at) - new Date(a.created_at));

    sortedAnnouncements.forEach(([key, announcement]) => {
        const announcementCard = createAnnouncementCard(key, announcement);
        announcementsList.appendChild(announcementCard);
    });
}

// Create announcement card
function createAnnouncementCard(announcementId, announcement) {
    const card = document.createElement('div');
    card.className = 'announcement-card';
    card.setAttribute('data-title', announcement.title);
    card.setAttribute('data-priority', announcement.priority);
    card.setAttribute('data-status', announcement.status);

    const createdDate = formatDate(announcement.created_at);
    const publishedDate = announcement.status === 'published' ? formatDate(announcement.updated_at) : 'Not published yet';

    card.innerHTML = `
        <div class="announcement-header">
            <div class="announcement-title-section">
                <h3 class="announcement-title">${escapeHtml(announcement.title)}</h3>
                <div class="announcement-badges">
                    <span class="priority-badge ${announcement.priority}-priority">${capitalizeFirstLetter(announcement.priority)} Priority</span>
                    <span class="status-badge ${announcement.status}">${capitalizeFirstLetter(announcement.status)}</span>
                </div>
            </div>
            <div class="announcement-actions">
                <button class="action-btn edit-btn" title="Edit" onclick="editAnnouncement('${announcementId}')">✏️</button>
                <button class="action-btn delete-btn" title="Delete" onclick="deleteAnnouncement('${announcementId}')">🗑️</button>
            </div>
        </div>
        
        <div class="announcement-meta">
            <span class="meta-item">Created: ${createdDate}</span>
            <span class="meta-item">Published: ${publishedDate}</span>
        </div>
        
        <div class="announcement-content">
            <p>${escapeHtml(announcement.content)}</p>
        </div>
    `;

    // Add hover effects
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-4px)';
        this.style.boxShadow = '0 12px 24px rgba(0, 0, 0, 0.15)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.05)';
    });

    return card;
}

// Display no announcements message
function displayNoAnnouncements() {
    const announcementsList = document.getElementById('announcementsList');
    announcementsList.innerHTML = `
        <div class="loading-state" style="text-align: center; padding: 40px; color: #666;">
            <div style="font-size: 48px; margin-bottom: 16px;">📢</div>
            <div>No announcements found. Create your first announcement!</div>
        </div>
    `;
}

// Update statistics
function updateStats() {
    const total = Object.keys(allAnnouncements).length;
    const published = Object.values(allAnnouncements).filter(a => a.status === 'published').length;

    document.getElementById('totalCount').textContent = total;
    document.getElementById('publishedCount').textContent = published;
}

// Filter announcements
function filterAnnouncements(searchTerm) {
    if (!searchTerm) {
        filteredAnnouncements = { ...allAnnouncements };
    } else {
        filteredAnnouncements = {};
        Object.entries(allAnnouncements).forEach(([key, announcement]) => {
            if (announcement.title.toLowerCase().includes(searchTerm) ||
                announcement.content.toLowerCase().includes(searchTerm)) {
                filteredAnnouncements[key] = announcement;
            }
        });
    }
    
    displayAnnouncements(filteredAnnouncements);
    
    // Show search results toast
    if (searchTerm) {
        const count = Object.keys(filteredAnnouncements).length;
        Swal.fire({
            title: `${count} announcement(s) found`,
            icon: 'info',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }
}

// Edit announcement function
// Edit announcement function
function editAnnouncement(announcementId) {
    const announcement = allAnnouncements[announcementId];
    if (!announcement) return;

    // Store the current editing ID
    currentEditingAnnouncementId = announcementId;

    // Populate the form with current data
    document.getElementById('editAnnouncementTitle').value = announcement.title || '';
    document.getElementById('editAnnouncementContent').value = announcement.content || '';
    document.getElementById('editAnnouncementPriority').value = announcement.priority || 'medium';
    document.getElementById('editAnnouncementStatus').value = announcement.status || 'draft';

    // Show the edit modal
    const editAnnouncementModal = document.getElementById('editAnnouncementModal');
    editAnnouncementModal.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Focus on the first editable field
    setTimeout(() => {
        document.getElementById('editAnnouncementPriority').focus();
    }, 300);
}
// Delete announcement function
function deleteAnnouncement(announcementId) {
    const announcement = allAnnouncements[announcementId];
    if (announcement) {
        Swal.fire({
            title: 'Are you sure?',
            html: `You are about to delete "<strong>${announcement.title}</strong>"<br><small>This action cannot be undone!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d32f2f',
            cancelButtonColor: '#666',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show deleting animation
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait while we delete the announcement.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                const announcementRef = database.ref(`announcements/${announcementId}`);
                announcementRef.remove()
                    .then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Announcement has been deleted successfully.',
                            confirmButtonColor: '#2196f3',
                            timer: 2000
                        });
                    })
                    .catch((error) => {
                        console.error('Error deleting announcement:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Delete Failed',
                            text: 'Failed to delete announcement. Please try again.',
                            confirmButtonColor: '#d32f2f'
                        });
                    });
            }
        });
    }
}

// Handle load errors
function handleLoadError(error) {
    if (error.code === 'PERMISSION_DENIED') {
        Swal.fire({
            icon: 'error',
            title: 'Permission Denied',
            html: `
                <div style="text-align: left;">
                    <p>Your Firebase database rules are blocking access. Please update your Firebase Realtime Database rules to:</p>
                    <pre style="background: #f5f5f5; padding: 10px; border-radius: 5px; text-align: left; margin: 10px 0; font-size: 12px;">
{
  "rules": {
    ".read": true,
    ".write": true
  }
}</pre>
                    <p><small>⚠️ Note: These rules allow public access. For production, implement proper authentication.</small></p>
                </div>
            `,
            confirmButtonColor: '#2196f3'
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: `Failed to load announcements: ${error.message}. Please refresh the page.`,
            confirmButtonColor: '#2196f3'
        });
    }
}

// Utility functions
function formatDate(dateString) {
    if (!dateString) return 'No date';
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'numeric',
            day: 'numeric'
        });
    } catch (error) {
        return 'Invalid date';
    }
}

function capitalizeFirstLetter(string) {
    if (!string) return '';
    return string.charAt(0).toUpperCase() + string.slice(1);
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}
</script>
@endsection