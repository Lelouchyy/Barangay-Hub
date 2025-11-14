@extends('layouts.admindashboardlayout')

@section('content')
<style>
    .request-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    /* Tabs - Matching your theme */
    .tabs {
        display: flex;
        gap: 0;
        margin-bottom: 2rem;
        border-bottom: 2px solid #e5e7eb;
        flex-wrap: wrap;
    }

    .tab {
        padding: 1rem 2rem;
        background: transparent;
        border: none;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .tab:hover {
        background: #f9fafb;
    }

    .tab.active {
        border-bottom-color: currentColor;
    }

    .tab.request {
        color: #2563eb;
    }

    .tab.approved {
        color: #2563eb;
    }

    .tab.disapproved {
        color: #dc2626;
    }

    .tab.cancelled {
        color: #f59e0b;
    }

    .tab.completed {
        color: #10b981;
    }

    .tab-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.5rem;
        height: 1.5rem;
        padding: 0 0.5rem;
        background: currentColor;
        color: white;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-left: 0.5rem;
    }
    
    .tab.request .tab-count {
        background: #7c3aed;
    }
    
    .tab.approved .tab-count {
        background: #2563eb;
    }
    
    .tab.disapproved .tab-count {
        background: #dc2626;
    }
    
    .tab.cancelled .tab-count {
        background: #f59e0b;
    }
    
    .tab.completed .tab-count {
        background: #10b981;
    }

    /* Table - Matching your green theme */
    .table-container {
        overflow-x: auto;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .requests-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .requests-table thead {
        background: #2563eb;
        color: white;
    }

    .requests-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .requests-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
    }

    .requests-table tbody tr {
        transition: background 0.2s ease;
    }

    .requests-table tbody tr:hover {
        background: #f9fafb;
    }

    .requests-table tbody tr:last-child td {
        border-bottom: none;
    }

    .doc-type-badge {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        background: #dbeafe;
        color: #1e40af;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
    }

    .view-btn {
        padding: 0.5rem 1.25rem;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .view-btn:hover {
        background: #1d4ed8;
    }

    .generate-btn {
        padding: 0.5rem 1rem;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-right: 0.5rem;
    }

    .generate-btn:hover {
        background: #1d4ed8;
    }

    .complete-btn {
        padding: 0.5rem 1rem;
        background: #16a34a;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .complete-btn:hover {
        background: #15803d;
    }
    
    .generate-btn.generated {
        background: #10b981;
        color: white;
    }
    
    .generate-btn.generated:hover {
        background: #059669;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #9ca3af;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state-text {
        font-size: 1rem;
        font-weight: 500;
        color: #6b7280;
    }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
        z-index: 9999;
        padding: 1rem;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        padding: 1.5rem 2rem;
        background: #2563eb;
        color: white;
        border-radius: 12px 12px 0 0;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h2 {
        font-size: 1.5rem;
        margin: 0;
        font-weight: 700;
    }

    .modal-close-btn {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        font-size: 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
        padding: 2rem;
    }

    .detail-group {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .detail-group:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        letter-spacing: 0.05em;
    }

    .detail-value {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 500;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .modal-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
        flex-wrap: wrap;
    }

    .action-btn {
        flex: 1;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        min-width: 120px;
    }

    .btn-approve {
        background: #2563eb;
        color: white;
    }

    .btn-approve:hover {
        background: #1d4ed8;
    }

    .btn-disapprove {
        background: #dc2626;
        color: white;
    }

    .btn-disapprove:hover {
        background: #b91c1c;
    }

    .btn-cancel {
        background: #f59e0b;
        color: white;
    }

    .btn-cancel:hover {
        background: #d97706;
    }

    .btn-complete {
        background: #10b981;
        color: white;
    }

    .btn-complete:hover {
        background: #059669;
    }

    .btn-close {
        background: #6b7280;
        color: white;
    }

    .btn-close:hover {
        background: #4b5563;
    }

    .status-badge {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .status-pending {
        background: #dcfce7;
        color: #166534;
    }

    .status-approved {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-disapproved {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-cancelled {
        background: #fef3c7;
        color: #92400e;
    }

    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }

    /* Follow-up Section Styles */
    .followup-section {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e5e7eb;
    }

    .followup-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
    }

    .followup-badge {
        background: #ef4444;
        color: white;
        padding: 0.25rem 0.625rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .followup-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-height: 300px;
        overflow-y: auto;
    }

    .followup-item {
        background: #f9fafb;
        border-left: 4px solid #3b82f6;
        padding: 1rem;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .followup-item:hover {
        background: #f3f4f6;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .followup-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        color: #6b7280;
    }

    .followup-user {
        font-weight: 600;
        color: #2563eb;
    }

    .followup-time {
        font-size: 0.8125rem;
    }

    .followup-message {
        color: #1f2937;
        line-height: 1.6;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .no-followups {
        text-align: center;
        padding: 2rem;
        color: #9ca3af;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .request-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .tabs {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tab {
            white-space: nowrap;
            padding: 0.875rem 1.25rem;
        }

        .table-container {
            overflow-x: auto;
        }

        .requests-table {
            min-width: 800px;
        }

        .detail-row {
            grid-template-columns: 1fr;
        }

        .modal-actions {
            flex-direction: column;
        }

        .action-btn {
            width: 100%;
        }

        .modal-body {
            padding: 1.5rem;
        }
    }
    .swal2-container{
        z-index: 10000 !important;
    }

    /* Custom SweetAlert Actions */
    .swal-custom-actions {
        display: flex !important;
        gap: 0.75rem !important;
        width: 100% !important;
        justify-content: center !important;
    }

    .swal-preview-btn, .swal-send-btn {
        flex: 1 !important;
        max-width: 200px !important;
    }
</style>

<div class="request-container">
    <h1 class="page-title">Online Request</h1>

    <div class="tabs">
        <button class="tab request active" onclick="switchTab('pending')">
            Request 
            <span class="tab-count" id="pendingCount">0</span>
        </button>
        <button class="tab approved" onclick="switchTab('approved')">
            Approved 
            <span class="tab-count" id="approvedCount">0</span>
        </button>
        <button class="tab disapproved" onclick="switchTab('disapproved')">
            Disapproved 
            <span class="tab-count" id="disapprovedCount">0</span>
        </button>
        <button class="tab cancelled" onclick="switchTab('cancelled')">
            Cancelled 
            <span class="tab-count" id="cancelledCount">0</span>
        </button>
        <button class="tab completed" onclick="switchTab('completed')">
            Completed 
            <span class="tab-count" id="completedCount">0</span>
        </button>
    </div>

    <div class="table-container">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NAME</th>
                    <th>TYPE</th>
                    <th>DATE</th>
                    <th>QTY</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody id="requestsTableBody">
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon">📋</div>
                            <div class="empty-state-text">Loading requests...</div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- View Request Modal -->
<div class="modal-overlay" id="viewModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Request Details</h2>
            <button class="modal-close-btn" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Dynamic content will be inserted here -->
        </div>
    </div>
</div>

<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- jsPDF for document generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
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
const database = firebase.database();

let allRequests = {};
let currentTab = 'pending';
let currentRequestId = null;
let currentRequestData = null;

document.addEventListener('DOMContentLoaded', function() {
    loadRequests();
});

function loadRequests() {
    database.ref('document_requests').on('value', snapshot => {
        allRequests = snapshot.val() || {};
        updateTabCounts();
        displayRequests(currentTab);
    });
}

function updateTabCounts() {
    const counts = {
        pending: 0,
        approved: 0,
        disapproved: 0,
        cancelled: 0,
        completed: 0
    };
    
    Object.values(allRequests).forEach(req => {
        if (counts.hasOwnProperty(req.status)) {
            counts[req.status]++;
        }
    });
    
    document.getElementById('pendingCount').textContent = counts.pending;
    document.getElementById('approvedCount').textContent = counts.approved;
    document.getElementById('disapprovedCount').textContent = counts.disapproved;
    document.getElementById('cancelledCount').textContent = counts.cancelled;
    document.getElementById('completedCount').textContent = counts.completed;
}

function switchTab(tab) {
    currentTab = tab;
    
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    event.target.classList.add('active');
    
    displayRequests(tab);
}

function displayRequests(status) {
    const tbody = document.getElementById('requestsTableBody');
    
    const filteredRequests = Object.entries(allRequests).filter(([id, req]) => req.status === status);
    
    if (filteredRequests.length === 0) {
        const statusName = status.charAt(0).toUpperCase() + status.slice(1);
        tbody.innerHTML = `
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-state-icon">📋</div>
                        <div class="empty-state-text">No ${statusName.toLowerCase()} requests found</div>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = filteredRequests.map(([id, req], index) => {
        let actionButtons = '';
        
        // Check if there are follow-ups
        const hasFollowUps = req.followUps && Object.keys(req.followUps).length > 0;
        const followUpCount = hasFollowUps ? Object.keys(req.followUps).length : 0;
        
        // Check if document has been generated
        const hasGeneratedDoc = req.generatedDocument && req.generatedDocument.pdfData;
        
        if (status === 'approved') {
            // Show only Generate/Generated button for approved requests
            const generateBtnText = hasGeneratedDoc ? '✓ Generated' : 'Generate';
            const generateBtnClass = hasGeneratedDoc ? 'generate-btn generated' : 'generate-btn';
            
            actionButtons = `
                <div class="action-buttons">
                    <button class="${generateBtnClass}" onclick="generateDocument('${id}')">${generateBtnText}</button>
                </div>
            `;
        } else {
            // Show View button with follow-up badge outside for other statuses
            actionButtons = `
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button class="view-btn" onclick="viewRequest('${id}')">📄 View</button>
                    ${hasFollowUps ? `<span style="background: #ef4444; color: white; font-size: 11px; padding: 4px 8px; border-radius: 12px; font-weight: bold; min-width: 24px; text-align: center;">${followUpCount}</span>` : ''}
                </div>
            `;
        }
        
        return `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHtml(req.fullName || req.ownerName || 'N/A')}</td>
                <td><span class="doc-type-badge">${escapeHtml(req.documentType)}</span></td>
                <td>${formatDate(req.requestedAt)}</td>
                <td>1</td>
                <td>${actionButtons}</td>
            </tr>
        `;
    }).join('');
}

function viewRequest(requestId) {
    currentRequestId = requestId;
    currentRequestData = allRequests[requestId];
    
    if (!currentRequestData) return;
    
    const modalBody = document.getElementById('modalBody');
    
    let detailsHTML = `
        <div class="detail-group">
            <div class="detail-label">Document Type</div>
            <div class="detail-value">${escapeHtml(currentRequestData.documentType)}</div>
        </div>
        
        <div class="detail-group">
            <div class="detail-label">Request Status</div>
            <div class="detail-value">
                <span class="status-badge status-${currentRequestData.status}">
                    ${capitalizeFirst(currentRequestData.status)}
                </span>
            </div>
        </div>
        
        <div class="detail-group">
            <div class="detail-row">
                <div>
                    <div class="detail-label">Requester Name</div>
                    <div class="detail-value">${escapeHtml(currentRequestData.fullName || currentRequestData.ownerName || 'N/A')}</div>
                </div>
                <div>
                    <div class="detail-label">Date Requested</div>
                    <div class="detail-value">${formatDate(currentRequestData.requestedAt)}</div>
                </div>
            </div>
        </div>
    `;
    
    if (currentRequestData.address) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-label">Zone</div>
                <div class="detail-value">${escapeHtml(currentRequestData.address)}</div>
            </div>
        `;
    }
    
    if (currentRequestData.birthDate) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-row">
                    <div>
                        <div class="detail-label">Birth Date</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.birthDate)}</div>
                    </div>
                    <div>
                        <div class="detail-label">Civil Status</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.civilStatus || 'N/A')}</div>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (currentRequestData.monthlyIncome) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-row">
                    <div>
                        <div class="detail-label">Monthly Income</div>
                        <div class="detail-value">₱${escapeHtml(currentRequestData.monthlyIncome)}</div>
                    </div>
                    <div>
                        <div class="detail-label">Dependents</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.dependents || '0')}</div>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (currentRequestData.businessName) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-label">Business Name</div>
                <div class="detail-value">${escapeHtml(currentRequestData.businessName)}</div>
            </div>
            <div class="detail-group">
                <div class="detail-row">
                    <div>
                        <div class="detail-label">Business Type</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.businessType || 'N/A')}</div>
                    </div>
                    <div>
                        <div class="detail-label">Business Zone</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.businessAddress || 'N/A')}</div>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (currentRequestData.constructionType) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-row">
                    <div>
                        <div class="detail-label">Construction Type</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.constructionType)}</div>
                    </div>
                    <div>
                        <div class="detail-label">Floor Area</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.floorArea || 'N/A')} sq.m</div>
                    </div>
                </div>
            </div>
            <div class="detail-group">
                <div class="detail-row">
                    <div>
                        <div class="detail-label">Number of Floors</div>
                        <div class="detail-value">${escapeHtml(currentRequestData.numberOfFloors || 'N/A')}</div>
                    </div>
                    <div>
                        <div class="detail-label">Estimated Cost</div>
                        <div class="detail-value">₱${escapeHtml(currentRequestData.estimatedCost || 'N/A')}</div>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (currentRequestData.purpose) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-label">Purpose</div>
                <div class="detail-value">${escapeHtml(currentRequestData.purpose)}</div>
            </div>
        `;
    }
    
    if (currentRequestData.businessNature) {
        detailsHTML += `
            <div class="detail-group">
                <div class="detail-label">Nature of Business</div>
                <div class="detail-value">${escapeHtml(currentRequestData.businessNature)}</div>
            </div>
        `;
    }
    
    // Follow-up Section
    if (currentRequestData.followUps) {
        const followUps = Object.entries(currentRequestData.followUps);
        const followUpCount = followUps.length;
        
        detailsHTML += `
            <div class="followup-section">
                <div class="followup-header">
                    <span>💬 Follow-up Messages</span>
                    <span class="followup-badge">${followUpCount}</span>
                </div>
                <div class="followup-list">
        `;
        
        // Sort by timestamp (newest first)
        followUps.sort((a, b) => new Date(b[1].timestamp) - new Date(a[1].timestamp));
        
        followUps.forEach(([followUpId, followUp]) => {
            const followUpDate = new Date(followUp.timestamp);
            const formattedDate = followUpDate.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            detailsHTML += `
                <div class="followup-item">
                    <div class="followup-meta">
                        <span class="followup-user">${escapeHtml(followUp.userName || 'User')}</span>
                        <span class="followup-time">${formattedDate}</span>
                    </div>
                    <div class="followup-message">${escapeHtml(followUp.message)}</div>
                </div>
            `;
        });
        
        detailsHTML += `
                </div>
            </div>
        `;
    }
    
    let actionsHTML = '';
    if (currentRequestData.status === 'pending') {
        actionsHTML = `
            <div class="modal-actions">
                <button class="action-btn btn-approve" onclick="updateStatus('approved')">✓ Approve</button>
                <button class="action-btn btn-disapprove" onclick="updateStatus('disapproved')">✗ Disapprove</button>
                <button class="action-btn btn-close" onclick="closeModal()">Close</button>
            </div>
        `;
    } else if (currentRequestData.status === 'approved') {
        actionsHTML = `
            <div class="modal-actions">
                <button class="action-btn btn-cancel" onclick="updateStatus('cancelled')">Cancel Request</button>
                <button class="action-btn btn-close" onclick="closeModal()">Close</button>
            </div>
        `;
    } else {
        actionsHTML = `
            <div class="modal-actions">
                <button class="action-btn btn-close" onclick="closeModal()">Close</button>
            </div>
        `;
    }
    
    modalBody.innerHTML = detailsHTML + actionsHTML;
    document.getElementById('viewModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('viewModal').classList.remove('active');
    document.body.style.overflow = 'auto';
    currentRequestId = null;
    currentRequestData = null;
}

function generateDocument(requestId) {
    currentRequestId = requestId;
    currentRequestData = allRequests[requestId];
    
    // Show loading
    Swal.fire({
        title: 'Generating Document...',
        text: 'Please wait while we create your document.',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    try {
        // Initialize jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Get document type
        const docType = currentRequestData.documentType;
        
        // Generate based on document type
        if (docType === 'Certificate of Indigency') {
            generateIndigencyCertificate(doc, currentRequestData);
        } else if (docType === 'Barangay Clearance') {
            generateBarangayClearance(doc, currentRequestData);
        } else if (docType === 'Barangay Business Permit') {
            generateBusinessPermit(doc, currentRequestData);
        } else if (docType === 'Building Permit') {
            generateBuildingPermit(doc, currentRequestData);
        } else if (docType === 'Resident Certificate') {
            generateResidentCertificate(doc, currentRequestData);
        } else {
            // Generic document for other types
            generateGenericDocument(doc, currentRequestData);
        }
        
        // Convert PDF to base64 for storage
        const pdfBase64 = doc.output('datauristring');
        
        // Close loading
        Swal.close();
        
        // Show preview/send options WITHOUT loading spinner
        Swal.fire({
            title: 'Document Generated!',
            html: `
                <p>The document has been generated successfully.</p>
                <p><strong>${docType}</strong> for <strong>${currentRequestData.fullName || currentRequestData.ownerName}</strong></p>
            `,
            icon: 'success',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#2563eb',
            denyButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Preview',
            denyButtonText: 'Send to User',
            cancelButtonText: 'Close',
            allowOutsideClick: true,
            customClass: {
                actions: 'swal-custom-actions'
            },
            didOpen: () => {
                // Make sure no loading spinner shows
                Swal.hideLoading();
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Preview - Open in new window
                const pdfBlob = doc.output('blob');
                const url = URL.createObjectURL(pdfBlob);
                window.open(url, '_blank');
            } else if (result.isDenied) {
                // Send to User - Save to Firebase
                savePDFToFirebase(requestId, pdfBase64, doc, docType);
            }
        });
        
    } catch (error) {
        console.error('Error generating document:', error);
        Swal.fire({
            icon: 'error',
            title: 'Generation Failed',
            text: 'Failed to generate document. Please try again.',
            confirmButtonColor: '#2563eb'
        });
    }
}

function savePDFToFirebase(requestId, pdfBase64, doc, docType) {
    // Show loading
    Swal.fire({
        title: 'Sending Document...',
        text: 'Please wait while we send the document to the user.',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    const filename = `${docType.replace(/\s+/g, '_')}_${new Date().getTime()}.pdf`;
    
    // Get current request data
    const currentData = allRequests[requestId];
    
    // Save document info and mark as completed
    database.ref(`document_requests/${requestId}`).set({
        ...currentData,
        generatedDocument: {
            filename: filename,
            pdfData: pdfBase64,
            generatedAt: new Date().toISOString(),
            generatedBy: 'admin',
            documentType: docType
        },
        status: 'completed',
        completedAt: new Date().toISOString(),
        updatedAt: new Date().toISOString(),
        updatedBy: 'admin'
    }).then(() => {
        // Update local data
        allRequests[requestId] = {
            ...currentData,
            generatedDocument: {
                filename: filename,
                pdfData: pdfBase64,
                generatedAt: new Date().toISOString(),
                generatedBy: 'admin',
                documentType: docType
            },
            status: 'completed',
            completedAt: new Date().toISOString()
        };
        
        Swal.fire({
            icon: 'success',
            title: 'Document Sent & Completed!',
            html: `
                <p>The document has been successfully sent to the user.</p>
                <p>Request has been automatically marked as <strong>Completed</strong>.</p>
            `,
            confirmButtonColor: '#2563eb',
            timer: 3000,
            timerProgressBar: true
        }).then(() => {
            // Refresh the display to show updated status
            displayRequests(currentTab);
        });
    }).catch(error => {
        console.error('Error saving to Firebase:', error);
        Swal.fire({
            icon: 'error',
            title: 'Failed to Send',
            text: 'Failed to send document to user. Please try again.',
            confirmButtonColor: '#2563eb'
        });
    });
}

// Certificate of Indigency Generator
function generateIndigencyCertificate(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    // Header
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    // Title
    doc.setFontSize(20);
    doc.text('CERTIFICATE OF INDIGENCY', pageWidth / 2, 60, { align: 'center' });
    
    // Horizontal line
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    // To Whom It May Concern
    doc.setFontSize(12);
    doc.setFont(undefined, 'bold');
    doc.text('TO WHOM IT MAY CONCERN:', 20, 80);
    
    // Body text
    doc.setFont(undefined, 'normal');
    const bodyY = 95;
    const indent = 30;
    
    doc.text('This is to certify that:', indent, bodyY);
    
    doc.setFont(undefined, 'bold');
    doc.text(`${data.fullName || 'N/A'}`, indent, bodyY + 10);
    doc.setFont(undefined, 'normal');
    doc.text(`${data.age || 'N/A'} years old, ${data.civilStatus || 'N/A'}`, indent, bodyY + 17);
    doc.text(`Residing at ${data.address || 'Barangay Lagasit, San Quintin, Pangasinan'}`, indent, bodyY + 24);
    
    doc.text('is a bonafide resident of this Barangay and is known to belong to an', indent, bodyY + 35);
    doc.text('indigent family in this community.', indent, bodyY + 42);
    
    doc.text(`This certification is being issued upon the request of the above-named`, indent, bodyY + 55);
    doc.text(`person for the purpose of: ${data.purpose || 'N/A'}`, indent, bodyY + 62);
    
    // Monthly Income
    doc.text(`Monthly Income: ₱${data.monthlyIncome || 'N/A'}`, indent, bodyY + 75);
    doc.text(`Number of Dependents: ${data.dependents || '0'}`, indent, bodyY + 82);
    
    // Date issued
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Issued this ${today}`, indent, bodyY + 100);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Barangay Clearance Generator
function generateBarangayClearance(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    // Header
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    // Title
    doc.setFontSize(20);
    doc.text('BARANGAY CLEARANCE', pageWidth / 2, 60, { align: 'center' });
    
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    // To Whom It May Concern
    doc.setFontSize(12);
    doc.setFont(undefined, 'bold');
    doc.text('TO WHOM IT MAY CONCERN:', 20, 80);
    
    doc.setFont(undefined, 'normal');
    const bodyY = 95;
    const indent = 30;
    
    doc.text('This is to certify that:', indent, bodyY);
    
    doc.setFont(undefined, 'bold');
    doc.text(`${data.fullName || 'N/A'}`, indent, bodyY + 10);
    doc.setFont(undefined, 'normal');
    doc.text(`${data.age || 'N/A'} years old, ${data.civilStatus || 'N/A'}`, indent, bodyY + 17);
    doc.text(`Residing at ${data.address || 'Barangay Lagasit, San Quintin, Pangasinan'}`, indent, bodyY + 24);
    
    doc.text('is a bonafide resident of this Barangay and is known to be of good moral', indent, bodyY + 35);
    doc.text('character in this community. He/She has no pending criminal or civil cases', indent, bodyY + 42);
    doc.text('filed before the Barangay.', indent, bodyY + 49);
    
    doc.text(`This clearance is being issued upon the request of the above-named`, indent, bodyY + 62);
    doc.text(`person for the purpose of: ${data.purpose || 'N/A'}`, indent, bodyY + 69);
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Issued this ${today} at Barangay Lagasit, San Quintin, Pangasinan.`, indent, bodyY + 85);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Business Permit Generator
function generateBusinessPermit(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    doc.setFontSize(20);
    doc.text('BARANGAY BUSINESS PERMIT', pageWidth / 2, 60, { align: 'center' });
    
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    doc.setFontSize(12);
    doc.setFont(undefined, 'normal');
    const bodyY = 80;
    const indent = 20;
    
    doc.text(`Business Name: ${data.businessName || 'N/A'}`, indent, bodyY);
    doc.text(`Business Owner: ${data.ownerName || 'N/A'}`, indent, bodyY + 10);
    doc.text(`Business Type: ${data.businessType || 'N/A'}`, indent, bodyY + 20);
    doc.text(`Business Address: ${data.businessAddress || 'Barangay Lagasit, San Quintin'}`, indent, bodyY + 30);
    doc.text(`Nature of Business: ${data.businessNature || 'N/A'}`, indent, bodyY + 40);
    
    doc.text('This permit is issued subject to the compliance with existing laws, ordinances,', indent, bodyY + 55);
    doc.text('and regulations governing business operations in Barangay Lagasit.', indent, bodyY + 62);
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Date Issued: ${today}`, indent, bodyY + 75);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Building Permit Generator
function generateBuildingPermit(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    doc.setFontSize(20);
    doc.text('BUILDING PERMIT CLEARANCE', pageWidth / 2, 60, { align: 'center' });
    
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    doc.setFontSize(12);
    doc.setFont(undefined, 'normal');
    const bodyY = 80;
    const indent = 20;
    
    doc.text(`Owner Name: ${data.ownerName || 'N/A'}`, indent, bodyY);
    doc.text(`Location: ${data.location || 'Barangay Lagasit, San Quintin'}`, indent, bodyY + 10);
    doc.text(`Construction Type: ${data.constructionType || 'N/A'}`, indent, bodyY + 20);
    doc.text(`Floor Area: ${data.floorArea || 'N/A'} sq.m`, indent, bodyY + 30);
    doc.text(`Number of Floors: ${data.numberOfFloors || 'N/A'}`, indent, bodyY + 40);
    doc.text(`Estimated Cost: ₱${data.estimatedCost || 'N/A'}`, indent, bodyY + 50);
    
    doc.text('This certifies that the above construction complies with the barangay', indent, bodyY + 65);
    doc.text('zoning regulations and is hereby cleared for processing at the', indent, bodyY + 72);
    doc.text('Municipal Engineering Office.', indent, bodyY + 79);
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Date Issued: ${today}`, indent, bodyY + 92);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Resident Certificate Generator
function generateResidentCertificate(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    doc.setFontSize(20);
    doc.text('CERTIFICATE OF RESIDENCY', pageWidth / 2, 60, { align: 'center' });
    
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    doc.setFontSize(12);
    doc.setFont(undefined, 'bold');
    doc.text('TO WHOM IT MAY CONCERN:', 20, 80);
    
    doc.setFont(undefined, 'normal');
    const bodyY = 95;
    const indent = 30;
    
    doc.text('This is to certify that:', indent, bodyY);
    
    doc.setFont(undefined, 'bold');
    doc.text(`${data.fullName || 'N/A'}`, indent, bodyY + 10);
    doc.setFont(undefined, 'normal');
    doc.text(`${data.age || 'N/A'} years old, ${data.civilStatus || 'N/A'}`, indent, bodyY + 17);
    doc.text(`Residing at ${data.address || 'Barangay Lagasit, San Quintin, Pangasinan'}`, indent, bodyY + 24);
    
    doc.text('is a bonafide resident of this Barangay and has been residing herein', indent, bodyY + 35);
    doc.text(`since ${data.residenceYears || 'birth'}.`, indent, bodyY + 42);
    
    doc.text(`This certification is being issued upon request for: ${data.purpose || 'N/A'}`, indent, bodyY + 55);
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Issued this ${today} at Barangay Lagasit, San Quintin, Pangasinan.`, indent, bodyY + 70);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Generic Document Generator (fallback)
function generateGenericDocument(doc, data) {
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('Republic of the Philippines', pageWidth / 2, 20, { align: 'center' });
    doc.setFontSize(14);
    doc.text('Province of Pangasinan', pageWidth / 2, 27, { align: 'center' });
    doc.text('Municipality of San Quintin', pageWidth / 2, 34, { align: 'center' });
    doc.setFontSize(18);
    doc.text('BARANGAY LAGASIT', pageWidth / 2, 42, { align: 'center' });
    
    doc.setFontSize(20);
    doc.text(data.documentType.toUpperCase(), pageWidth / 2, 60, { align: 'center' });
    
    doc.setLineWidth(0.5);
    doc.line(20, 65, pageWidth - 20, 65);
    
    doc.setFontSize(12);
    doc.setFont(undefined, 'normal');
    const bodyY = 80;
    const indent = 20;
    
    // Display all available data
    let y = bodyY;
    Object.entries(data).forEach(([key, value]) => {
        if (key !== 'userId' && key !== 'status' && key !== 'requestedAt' && key !== 'documentType' && key !== 'followUps' && key !== 'generatedDocument' && value) {
            const label = key.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase());
            doc.text(`${label}: ${value}`, indent, y);
            y += 10;
        }
    });
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    doc.text(`Date Issued: ${today}`, indent, y + 10);
    
    // Signature with image
    addSignatureImage(doc, pageWidth, pageHeight);
}

// Helper function to add signature image to all documents
function addSignatureImage(doc, pageWidth, pageHeight) {
    const signatureY = pageHeight - 50;
    const signatureX = pageWidth - 65;
    
    // Laravel public path - signature image
    const signatureImageUrl = '/images/signature.png';
    
    // Add signature image above the line
    try {
        doc.addImage(signatureImageUrl, 'PNG', signatureX - 15, signatureY - 20, 50, 20);
    } catch (error) {
        console.error('Error loading signature image:', error);
    }
    
    // Signature line
    doc.setLineWidth(0.3);
    doc.line(signatureX - 20, signatureY, signatureX + 40, signatureY);
    
    // Text below signature
    doc.setFont(undefined, 'bold');
    doc.setFontSize(12);
    doc.text('RONALDO C. ONG', signatureX + 10, signatureY + 5, { align: 'center' });
    
    doc.setFont(undefined, 'bold');
    doc.setFontSize(10);
    doc.text('Barangay Captain', signatureX + 10, signatureY + 12, { align: 'center' });
    
    doc.setFont(undefined, 'normal');
    doc.setFontSize(9);
    doc.text('Barangay Lagasit, San Quintin, Pangasinan', signatureX + 10, signatureY + 18, { align: 'center' });
}

async function updateStatus(newStatus) {
    const statusText = capitalizeFirst(newStatus);
    
    const result = await Swal.fire({
        title: `${statusText} Request?`,
        text: `Are you sure you want to ${newStatus} this request?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: getStatusColor(newStatus),
        cancelButtonColor: '#6b7280',
        confirmButtonText: `Yes, ${statusText}`,
        cancelButtonText: 'Cancel'
    });
    
    if (result.isConfirmed) {
        try {
            Swal.fire({
                title: 'Processing...',
                text: 'Updating request status',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            // Get the current request data
            const currentData = allRequests[currentRequestId];
            
            // Update only the status fields, keeping all other data
            const updates = {
                ...currentData,
                status: newStatus,
                updatedAt: new Date().toISOString(),
                updatedBy: 'admin'
            };
            
            // Use set instead of update to replace the entire object
            await database.ref(`document_requests/${currentRequestId}`).set(updates);
            
            // Update local data
            allRequests[currentRequestId] = updates;
            
            closeModal();
            
            Swal.fire({
                icon: 'success',
                title: `Request ${statusText}!`,
                text: `The request has been ${newStatus} successfully.`,
                timer: 3000,
                showConfirmButton: false
            });
            
            // Refresh the display
            displayRequests(currentTab);
            
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Update Failed',
                text: 'Failed to update request status: ' + error.message,
                confirmButtonColor: '#2563eb'
            });
        }
    }
}

function getStatusColor(status) {
    const colors = {
        'approved': '#2563eb',
        'disapproved': '#dc2626',
        'cancelled': '#f59e0b',
        'completed': '#10b981'
    };
    return colors[status] || '#16a34a';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function truncate(str, length) {
    return str.length > length ? str.substring(0, length) + '...' : str;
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
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

document.getElementById('viewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('viewModal');
        if (modal.classList.contains('active')) {
            closeModal();
        }
    }
});
</script>
@endsection