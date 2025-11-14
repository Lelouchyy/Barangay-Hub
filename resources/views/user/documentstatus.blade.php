@extends('layouts.userlayout')

@section('content')
<style>
    .request-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .page-header h1 {
        font-size: 2rem;
        color: #1f2937;
        margin: 0;
        font-weight: 700;
    }

    .filter-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 0;
        background: white;
        border-bottom: 2px solid #e5e7eb;
        flex-wrap: wrap;
    }

    .filter-tab {
        padding: 1rem 2rem;
        background: transparent;
        color: #6b7280;
        border: none;
        border-bottom: 3px solid transparent;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
    }

    .filter-tab:hover {
        color: #2563eb;
        background: #f3f4f6;
    }

    .filter-tab.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
        background: transparent;
    }

    .filter-tab .count {
        background: #e5e7eb;
        padding: 0.125rem 0.5rem;
        border-radius: 12px;
        font-size: 0.875rem;
        min-width: 24px;
        text-align: center;
    }

    .filter-tab.active .count {
        background: #2563eb;
        color: white;
    }

    .table-container {
        background: white;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .request-table {
        width: 100%;
        border-collapse: collapse;
    }

    .request-table thead {
        background: #2563eb;
        color: white;
    }

    .request-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .request-table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background 0.2s ease;
    }

    .request-table tbody tr:hover {
        background: #f9fafb;
    }

    .request-table td {
        padding: 1.25rem 1rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }

    .doc-type-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: #dbeafe;
        color: #1e40af;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .action-btns {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        white-space: nowrap;
    }

    .btn-generate {
        background: #2563eb;
        color: white;
    }

    .btn-generate:hover {
        background: #1d4ed8;
    }

    .btn-followup {
        background: #f59e0b;
        color: white;
    }

    .btn-followup:hover {
        background: #d97706;
    }

    .btn-cancel {
        background: #dc2626;
        color: white;
    }

    .btn-cancel:hover {
        background: #b91c1c;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #6b7280;
        margin-bottom: 2rem;
    }

    .loading-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
    }

    .spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #2563eb;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 1rem;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .request-container {
            padding: 1rem;
        }

        .filter-tabs {
            overflow-x: auto;
        }

        .request-table {
            display: block;
            overflow-x: auto;
        }

        .action-btns {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="request-container">
    <div class="page-header">
        <h1>Document Status</h1>
    </div>

    <div class="filter-tabs">
        <button class="filter-tab" data-filter="pending">
            Request
            <span class="count" id="countPending">0</span>
        </button>
        <button class="filter-tab active" data-filter="approved">
            Approved
            <span class="count" id="countApproved">0</span>
        </button>
        <button class="filter-tab" data-filter="rejected">
            Disapproved
            <span class="count" id="countRejected">0</span>
        </button>
        <button class="filter-tab" data-filter="cancelled">
            Cancelled
            <span class="count" id="countCancelled">0</span>
        </button>
        <button class="filter-tab" data-filter="completed">
            Completed
            <span class="count" id="countCompleted">0</span>
        </button>
    </div>

    <div class="table-container">
        <div id="tableContent">
            <div class="loading-state">
                <div class="spinner"></div>
                <p>Loading your document requests...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let allRequests = [];
    let currentFilter = 'approved';
    let currentUserData = null;
    let currentUserId = null;

    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, waiting for Firebase...');
        setupFilterTabs();
        waitForFirebase();
    });

    function waitForFirebase() {
        if (typeof window.auth === 'undefined' || typeof window.database === 'undefined') {
            console.log('Firebase not ready yet, waiting...');
            setTimeout(waitForFirebase, 100);
            return;
        }
        console.log('✅ Firebase ready!');
        initializeApp();
    }

    function initializeApp() {
        console.log('\n=== STARTING APPLICATION ===');
        
        window.auth.onAuthStateChanged(function(user) {
            if (user) {
                console.log('✅ User authenticated:', user.uid);
                currentUserId = user.uid;
                
                sessionStorage.setItem('userId', user.uid);
                sessionStorage.setItem('userEmail', user.email);
                
                loadUserDataForStatus(user.uid);
            } else {
                console.log('❌ User not authenticated');
                showError('User not logged in. Please login to view your documents.');
            }
        });
    }

    function loadUserDataForStatus(userId) {
        console.log('🔍 Loading user data for UID:', userId);
        
        window.database.ref('users/' + userId).once('value')
            .then(snapshot => {
                const userData = snapshot.val();
                console.log('User data received:', userData);
                
                if (userData && typeof userData === 'object') {
                    currentUserData = userData;
                    
                    const fullName = `${userData.firstName || ''} ${userData.lastName || ''}`.trim();
                    sessionStorage.setItem('userName', fullName);
                    
                    console.log('✅ User data loaded successfully:', fullName);
                    loadDocumentRequests();
                } else {
                    console.error('⚠️ User data is invalid');
                    currentUserData = null;
                    loadDocumentRequests();
                }
            })
            .catch(error => {
                console.error('❌ Error loading user data:', error);
                currentUserData = null;
                loadDocumentRequests();
            });
    }

    function loadDocumentRequests() {
        if (!currentUserId) {
            console.error('❌ No user ID available');
            showError('User not logged in');
            return;
        }

        console.log('\n=== LOADING DOCUMENT REQUESTS ===');
        console.log('Current User ID:', currentUserId);

        window.database.ref('document_requests').once('value')
            .then(snapshot => {
                const requests = snapshot.val();
                allRequests = [];

                if (requests) {
                    console.log('📦 Total requests in database:', Object.keys(requests).length);
                    
                    Object.entries(requests).forEach(([requestId, request]) => {
                        if (request.userId === currentUserId) {
                            allRequests.push({
                                id: requestId,
                                ...request
                            });
                        }
                    });

                    console.log(`✅ Found ${allRequests.length} matching requests`);

                    allRequests.sort((a, b) => {
                        const dateA = new Date(a.requestedAt || 0);
                        const dateB = new Date(b.requestedAt || 0);
                        return dateB - dateA;
                    });
                } else {
                    console.log('ℹ️ No requests found in database');
                }

                updateCounts();
                displayRequests();
            })
            .catch(error => {
                console.error('❌ Error loading requests:', error);
                showError('Failed to load document requests: ' + error.message);
            });
    }

    function updateCounts() {
        const counts = {
            pending: allRequests.filter(r => r.status === 'pending').length,
            approved: allRequests.filter(r => r.status === 'approved').length,
            completed: allRequests.filter(r => r.status === 'completed').length,
            rejected: allRequests.filter(r => r.status === 'rejected').length,
            cancelled: allRequests.filter(r => r.status === 'cancelled').length
        };

        document.getElementById('countPending').textContent = counts.pending;
        document.getElementById('countApproved').textContent = counts.approved;
        document.getElementById('countCompleted').textContent = counts.completed;
        document.getElementById('countRejected').textContent = counts.rejected;
        document.getElementById('countCancelled').textContent = counts.cancelled;

        console.log('📊 Status Counts:', counts);
    }

    function displayRequests() {
        const container = document.getElementById('tableContent');
        let filteredRequests = allRequests.filter(r => r.status === currentFilter);

        console.log(`📋 Displaying ${filteredRequests.length} ${currentFilter} requests`);

        if (filteredRequests.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>No ${currentFilter} requests found</h3>
                    <p>You don't have any ${currentFilter} requests at the moment.</p>
                </div>
            `;
            return;
        }

        let tableHTML = `
            <table class="request-table">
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
                <tbody>
        `;

        filteredRequests.forEach((request, index) => {
            const userName = currentUserData ? 
                `${currentUserData.firstName || ''} ${currentUserData.lastName || ''}`.trim() : 
                'User';
            
            const formattedDate = new Date(request.requestedAt).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            const qty = request.quantity || 1;
            let actionButtons = '';
            
            const hasGeneratedDoc = request.generatedDocument && request.generatedDocument.pdfData;
            
            if (currentFilter === 'pending') {
                actionButtons = `
                    <button class="btn btn-followup" onclick="followUpRequest('${request.id}')">Follow up</button>
                    <button class="btn btn-cancel" onclick="cancelRequest('${request.id}')">Cancel</button>
                `;
            } else if (currentFilter === 'approved') {
                if (hasGeneratedDoc) {
                    actionButtons = `<button class="btn btn-generate" onclick="downloadDocument('${request.id}')">Download</button>`;
                } else {
                    actionButtons = `<span style="color: #6b7280; font-style: italic;">Waiting for document generation...</span>`;
                }
            } else if (currentFilter === 'completed') {
                actionButtons = `<button class="btn btn-generate" onclick="downloadDocument('${request.id}')">Download</button>`;
            } else if (currentFilter === 'rejected') {
                actionButtons = `<span style="color: #dc2626; font-weight: 500;">Request was disapproved</span>`;
            } else if (currentFilter === 'cancelled') {
                actionButtons = `<span style="color: #f59e0b; font-weight: 500;">Request was cancelled</span>`;
            }

            tableHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${userName}</td>
                    <td><span class="doc-type-badge">${request.documentType || 'N/A'}</span></td>
                    <td>${formattedDate}</td>
                    <td>${qty}</td>
                    <td><div class="action-btns">${actionButtons}</div></td>
                </tr>
            `;
        });

        tableHTML += `</tbody></table>`;
        container.innerHTML = tableHTML;
    }

    function setupFilterTabs() {
        const tabs = document.querySelectorAll('.filter-tab');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                currentFilter = this.dataset.filter;
                displayRequests();
            });
        });
    }

    function followUpRequest(requestId) {
        Swal.fire({
            title: 'Follow up Request',
            html: `
                <div style="text-align: left; margin-top: 20px;">
                    <label style="display: block; margin-bottom: 10px; color: #4b5563; font-weight: 500;">Enter your follow-up message:</label>
                    <textarea id="followUpMessage" placeholder="Type your message here..." rows="6" style="width: 100%; padding: 14px; border: 2px solid #d1d5db; border-radius: 10px; font-size: 15px; resize: vertical;"></textarea>
                    <div style="margin-top: 8px; font-size: 13px; color: #6b7280;">Minimum 10 characters required</div>
                </div>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            confirmButtonText: 'Send Follow-up',
            preConfirm: () => {
                const message = document.getElementById('followUpMessage').value.trim();
                if (!message || message.length < 10) {
                    Swal.showValidationMessage('Message should be at least 10 characters');
                    return false;
                }
                return message;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const followUpData = {
                    message: result.value,
                    timestamp: new Date().toISOString(),
                    userId: currentUserId,
                    userName: currentUserData ? 
                        `${currentUserData.firstName || ''} ${currentUserData.lastName || ''}`.trim() : 'User'
                };

                window.database.ref(`document_requests/${requestId}/followUps`).push(followUpData)
                    .then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Follow-up Sent!',
                            text: 'Your follow-up message has been sent to the admin.',
                            confirmButtonColor: '#2563eb',
                            timer: 3000
                        });
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to send follow-up. Please try again.',
                            confirmButtonColor: '#2563eb'
                        });
                    });
            }
        });
    }

    function cancelRequest(requestId) {
        Swal.fire({
            title: 'Cancel Request?',
            text: 'Are you sure you want to cancel this document request?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, cancel it'
        }).then((result) => {
            if (result.isConfirmed) {
                window.database.ref(`document_requests/${requestId}`).update({
                    status: 'cancelled',
                    cancelledAt: new Date().toISOString()
                }).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Request Cancelled',
                        confirmButtonColor: '#2563eb',
                        timer: 2000
                    });
                    loadDocumentRequests();
                });
            }
        });
    }

    function downloadDocument(requestId) {
        const request = allRequests.find(r => r.id === requestId);
        
        if (!request || !request.generatedDocument || !request.generatedDocument.pdfData) {
            Swal.fire({
                icon: 'error',
                title: 'No Document Available',
                text: 'The document has not been generated yet.',
                confirmButtonColor: '#2563eb'
            });
            return;
        }
        
        try {
            const base64Data = request.generatedDocument.pdfData.split(',')[1];
            const binaryString = window.atob(base64Data);
            const bytes = new Uint8Array(binaryString.length);
            for (let i = 0; i < binaryString.length; i++) {
                bytes[i] = binaryString.charCodeAt(i);
            }
            const blob = new Blob([bytes], { type: 'application/pdf' });
            
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = request.generatedDocument.filename || `${request.documentType}_${new Date().getTime()}.pdf`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            Swal.fire({
                icon: 'success',
                title: 'Download Started!',
                confirmButtonColor: '#2563eb',
                timer: 2000
            });
        } catch (error) {
            console.error('Download error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Download Failed',
                text: 'Failed to download document. Please try again.',
                confirmButtonColor: '#2563eb'
            });
        }
    }

    function showError(message) {
        const container = document.getElementById('tableContent');
        container.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">⚠️</div>
                <h3>Error</h3>
                <p>${message}</p>
            </div>
        `;
    }
</script>
@endsection