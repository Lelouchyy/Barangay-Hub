@extends('layouts.userlayout')

@section('content')
    <div class="header">
        <h1>Welcome to Barangay Automated and Information System</h1>
    </div>

    <!-- Document Cards -->
    <div class="cards-grid">
        <div class="doc-card">
            <div class="doc-icon green">📄</div>
            <h3>Brgy. Clearance</h3>
            <div class="count" id="clearanceCount">0</div>
        </div>

        <div class="doc-card">
            <div class="doc-icon blue">🎖️</div>
            <h3>Certificate of Indigency</h3>
            <div class="count" id="indigencyCount">0</div>
        </div>

        <div class="doc-card">
            <div class="doc-icon orange">💼</div>
            <h3>Brgy. Business Permit</h3>
            <div class="count" id="businessCount">0</div>
        </div>

        <div class="doc-card">
            <div class="doc-icon red">🏢</div>
            <h3>Building Permit</h3>
            <div class="count" id="buildingCount">0</div>
        </div>

        <div class="doc-card">
            <div class="doc-icon purple">📇</div>
            <h3>Resident Certificate</h3>
            <div class="count" id="residentCount">0</div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="content-grid">
        <!-- Map Section -->
        <div class="section map-section">
            <h2>Barangay Hall Location</h2>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d239.71020320437677!2d120.79170748063835!3d15.994595055628904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfil!2sph!4v1760887845263!5m2!1sfil!2sph" 
                    style="border:0; width: 100%; height: 100%; border-radius: 12px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <!-- Document Status -->
            <div class="section status-section">
                <h2>Document Request Status</h2>
                <div id="requestStatusContainer">
                    <div class="status-message" id="noStatusMessage">
                        <p style="text-align: center; color: #6b7280; padding: 2rem;">
                            Loading your document requests...
                        </p>
                    </div>
                    <div id="statusList" style="display: none;"></div>
                </div>
            </div>

            <!-- Emergency Hotlines -->
            <div class="section hotlines-section">
                <h2>Emergency Hotlines</h2>
                <div class="hotline-list">
                    <div class="hotline-item">
                        <div class="hotline-icon">🚨</div>
                        <div>
                            <div class="hotline-label">Emergency</div>
                            <div class="hotline-number">911</div>
                        </div>
                    </div>
                    <div class="hotline-item">
                        <div class="hotline-icon">📞</div>
                        <div>
                            <div class="hotline-label">Barangay Office</div>
                            <div class="hotline-number">09020294626</div>
                        </div>
                    </div>
                    <div class="hotline-item">
                        <div class="hotline-icon">🚑</div>
                        <div>
                            <div class="hotline-label">Health Center</div>
                            <div class="hotline-number">(639) 09-1236747</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .map-section {
            height: 600px;
        }

        .map-container {
            width: 100%;
            height: calc(100% - 60px);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .right-column {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .status-section {
            flex: 1;
            min-height: 300px;
            max-height: 350px;
            overflow-y: auto;
        }

        .hotlines-section {
            flex-shrink: 0;
        }

        .status-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .status-item {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .status-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .status-item.approved {
            border-left-color: #10b981;
            background: linear-gradient(to right, #f0fdf4, white);
        }

        .status-item.pending {
            border-left-color: #f59e0b;
            background: linear-gradient(to right, #fffbeb, white);
        }

        .status-item.rejected {
            border-left-color: #ef4444;
            background: linear-gradient(to right, #fef2f2, white);
        }

        .status-item.completed {
            border-left-color: #3b82f6;
            background: linear-gradient(to right, #eff6ff, white);
        }

        .status-item.cancelled {
            border-left-color: #6b7280;
            background: linear-gradient(to right, #f9fafb, white);
        }

        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .status-doc-type {
            font-weight: 700;
            font-size: 1.1rem;
            color: #1f2937;
        }

        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-badge.approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.cancelled {
            background: #f3f4f6;
            color: #4b5563;
        }

        .status-date {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }

        .status-purpose {
            font-size: 0.95rem;
            color: #4b5563;
            margin-top: 0.5rem;
            font-style: italic;
        }

        .hotline-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            margin-bottom: 0.75rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }

        .hotline-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .hotline-icon {
            font-size: 2rem;
        }

        .hotline-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .hotline-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6b7280;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state-text {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .empty-state-subtext {
            font-size: 0.9rem;
            color: #9ca3af;
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .count {
            animation: countUp 0.5s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .map-section {
                height: 400px;
            }

            .status-section {
                max-height: none;
                min-height: 200px;
            }

            .hotline-item {
                padding: 0.875rem;
            }

            .hotline-number {
                font-size: 1.1rem;
            }
        }

        /* Scrollbar styling for status section */
        .status-section::-webkit-scrollbar {
            width: 6px;
        }

        .status-section::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .status-section::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .status-section::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    <script>
        // Firebase references are available from userlayout
        const userId = sessionStorage.getItem('userId');

        // Document type mapping
        const docTypeMapping = {
            'barangay_clearance': 'Barangay Clearance',
            'certificate_of_indigency': 'Certificate of Indigency',
            'business_permit': 'Business Permit',
            'building_permit': 'Building Permit',
            'resident_certificate': 'Resident Certificate'
        };

        // Load dashboard data on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (!userId) {
                console.error('No user ID found');
                return;
            }

            loadDocumentCounts();
            loadRequestStatus();
        });

        // Load document counts for each type
        function loadDocumentCounts() {
            database.ref('document_requests')
                .orderByChild('userId')
                .equalTo(userId)
                .once('value')
                .then(snapshot => {
                    const counts = {
                        clearance: 0,
                        indigency: 0,
                        business: 0,
                        building: 0,
                        resident: 0
                    };

                    snapshot.forEach(childSnapshot => {
                        const request = childSnapshot.val();
                        const docType = request.documentType;

                        switch(docType) {
                            case 'barangay_clearance':
                                counts.clearance++;
                                break;
                            case 'certificate_of_indigency':
                                counts.indigency++;
                                break;
                            case 'business_permit':
                                counts.business++;
                                break;
                            case 'building_permit':
                                counts.building++;
                                break;
                            case 'resident_certificate':
                                counts.resident++;
                                break;
                        }
                    });

                    // Update the UI
                    document.getElementById('clearanceCount').textContent = counts.clearance;
                    document.getElementById('indigencyCount').textContent = counts.indigency;
                    document.getElementById('businessCount').textContent = counts.business;
                    document.getElementById('buildingCount').textContent = counts.building;
                    document.getElementById('residentCount').textContent = counts.resident;
                })
                .catch(error => {
                    console.error('Error loading document counts:', error);
                });
        }

        // Load request status - NOW SHOWS ALL STATUSES INCLUDING PENDING
        function loadRequestStatus() {
            database.ref('document_requests')
                .orderByChild('userId')
                .equalTo(userId)
                .once('value')
                .then(snapshot => {
                    const statusList = document.getElementById('statusList');
                    const noStatusMessage = document.getElementById('noStatusMessage');
                    
                    if (!snapshot.exists() || snapshot.numChildren() === 0) {
                        noStatusMessage.innerHTML = `
                            <div class="empty-state">
                                <div class="empty-state-icon">📋</div>
                                <div class="empty-state-text">No Document Requests Yet</div>
                                <div class="empty-state-subtext">Start by requesting a document from the Request Document page</div>
                            </div>
                        `;
                        return;
                    }

                    // Collect all requests
                    let allRequests = [];
                    snapshot.forEach(childSnapshot => {
                        const request = childSnapshot.val();
                        allRequests.push({
                            id: childSnapshot.key,
                            ...request
                        });
                    });

                    // Sort by date (newest first)
                    allRequests.sort((a, b) => {
                        const dateA = new Date(a.requestedAt || 0);
                        const dateB = new Date(b.requestedAt || 0);
                        return dateB - dateA;
                    });

                    // Build HTML for all requests
                    let requestsHTML = '<div class="status-list">';

                    allRequests.forEach(request => {
                        const status = request.status || 'pending';
                        const docType = docTypeMapping[request.documentType] || request.documentType;
                        
                        // Format date properly with error handling
                        let formattedDate = 'N/A';
                        if (request.requestedAt) {
                            try {
                                const date = new Date(request.requestedAt);
                                if (!isNaN(date.getTime())) {
                                    formattedDate = date.toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric'
                                    });
                                }
                            } catch (e) {
                                console.error('Date parsing error:', e);
                            }
                        }

                        // Status text and emoji
                        let statusText = status.charAt(0).toUpperCase() + status.slice(1);
                        let statusEmoji = '';
                        
                        switch(status) {
                            case 'pending':
                                statusEmoji = '⏳';
                                break;
                            case 'approved':
                                statusEmoji = '✅';
                                break;
                            case 'rejected':
                                statusEmoji = '❌';
                                break;
                            case 'completed':
                                statusEmoji = '✓';
                                break;
                            case 'cancelled':
                                statusEmoji = '🚫';
                                break;
                        }

                        requestsHTML += `
                            <div class="status-item ${status}">
                                <div class="status-header">
                                    <span class="status-doc-type">${docType}</span>
                                    <span class="status-badge ${status}">${statusEmoji} ${statusText}</span>
                                </div>
                                ${request.purpose ? `<div class="status-purpose">Purpose: ${request.purpose}</div>` : ''}
                                <div class="status-date">📅 Requested on ${formattedDate}</div>
                            </div>
                        `;
                    });

                    requestsHTML += '</div>';

                    statusList.innerHTML = requestsHTML;
                    statusList.style.display = 'block';
                    noStatusMessage.style.display = 'none';
                })
                .catch(error => {
                    console.error('Error loading request status:', error);
                    document.getElementById('noStatusMessage').innerHTML = `
                        <div class="empty-state">
                            <div class="empty-state-icon">⚠️</div>
                            <div class="empty-state-text">Error Loading Requests</div>
                            <div class="empty-state-subtext">Please refresh the page to try again</div>
                        </div>
                    `;
                });
        }
    </script>
@endsection