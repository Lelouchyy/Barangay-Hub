@extends('layouts.admindashboardlayout')

@section('content')
    <style>
        /* Residents Page Styles */
        .residents-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease-out;
        }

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
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Page Header */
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

        .add-resident-btn {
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
        }

        .add-resident-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
        }

        .btn-icon {
            font-size: 16px;
            font-weight: bold;
        }

        /* Search & Filter Section */
        .search-section {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
            animation: scaleIn 0.6s ease-out 0.1s backwards;
        }

        .filter-controls {
            display: flex;
            gap: 15px;
            align-items: center;
            width: 100%;
        }

        .search-container {
            flex: 2;
            min-width: 0;
        }

        .filter-container {
            flex: 1;
            min-width: 180px;
        }

        .filter-select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
        }

        .filter-select:focus {
            border-color: #2196f3;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
            transform: translateY(-1px);
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            color: #666;
            font-size: 16px;
        }

        .search-input {
            width: 100%;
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

        /* Residents List */
        .residents-list-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
            overflow: hidden;
            animation: scaleIn 0.6s ease-out 0.2s backwards;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            padding: 24px;
            margin: 0;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
            padding-left: 39px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 24px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            border-radius: 2px;
        }

        .table-container {
            overflow-x: auto;
        }

        .residents-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .residents-table th {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: #666;
            border-bottom: 1px solid #f0f0f0;
            white-space: nowrap;
        }

        .residents-table td {
            padding: 20px 16px;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: middle;
        }

        .resident-row {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .resident-row:hover {
            background: linear-gradient(135deg, #f8f9ff, #f0f8ff);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(33, 150, 243, 0.1);
        }

        .resident-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .resident-info {
            color: #666;
            font-size: 13px;
        }

        .action-buttons {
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
        }

        .view-btn {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
        }

        .view-btn:hover {
            background: linear-gradient(135deg, #bbdefb, #90caf9);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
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

        /* Modal Styles */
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
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            transform: scale(0.7) translateY(-50px);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-overlay.active .modal-container {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            padding: 24px 24px 16px 24px;
            border-bottom: 1px solid #f0f0f0;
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
            min-height: 80px;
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

        .loading-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .loading-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #2196f3;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 20px;
            }

            .filter-controls {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .search-container,
            .filter-container {
                flex: none;
                max-width: none;
                min-width: 0;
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
            }
        }
    </style>

    <div class="residents-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">Residents</h1>
                <p class="page-subtitle">Manage barangay residents and their information.</p>
            </div>
            <button class="add-resident-btn" id="addResidentBtn">
                <span class="btn-icon">+</span>
                Add Resident
            </button>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="filter-controls">
                <div class="search-container">
                    <div class="search-input-wrapper">
                        <span class="search-icon">🔍</span>
                        <input type="text" class="search-input" placeholder="Search residents by name, contact..." id="searchInput">
                    </div>
                </div>
                <div class="filter-container">
                    <select class="filter-select" id="zoneFilter">
                        <option value="">All Zones</option>
                        <option value="Zone 1">Zone 1</option>
                        <option value="Zone 2">Zone 2</option>
                        <option value="Zone 3">Zone 3</option>
                        <option value="Zone 4">Zone 4</option>
                        <option value="Zone 5">Zone 5</option>
                        <option value="Zone 6">Zone 6</option>
                    </select>
                </div>
                <div class="filter-container">
                    <select class="filter-select" id="ageFilter">
                        <option value="">All Age Categories</option>
                        <option value="0-1">Infant (0-1)</option>
                        <option value="2-4">Toddler (2-4)</option>
                        <option value="5-12">Child (5-12)</option>
                        <option value="13-17">Teen/Adolescent (13-17)</option>
                        <option value="18-59">Adult (18-59)</option>
                        <option value="60+">Senior/Elderly (60+)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Residents List -->
        <div class="residents-list-section">
            <h3 class="section-title">Residents List</h3>
            <div class="table-container">
                <table class="residents-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Contact</th>
                            <th>Zone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="residentsTableBody">
                        <tr>
                            <td colspan="6" class="loading-state">Loading residents...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Resident Modal -->
    <div class="modal-overlay" id="residentModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Add New Resident</h2>
                <button class="modal-close" id="closeModal">×</button>
            </div>
            <div class="modal-body">
                <form id="residentForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName" class="form-label">First Name</label>
                            <input type="text" id="firstName" name="first_name" class="form-input" placeholder="Enter first name" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input type="text" id="lastName" name="last_name" class="form-input" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="middleName" class="form-label">Middle Name</label>
                            <input type="text" id="middleName" name="middle_name" class="form-input" placeholder="Enter middle name">
                        </div>
                        <div class="form-group">
                            <label for="birthdate" class="form-label">Birthdate (MM/DD/YYYY)</label>
                            <input type="text" id="birthdate" name="birthdate" class="form-input" placeholder="MM/DD/YYYY" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender" class="form-label">Gender</label>
                            <select id="gender" name="gender" class="form-select" required>
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="civilStatus" class="form-label">Civil Status</label>
                            <select id="civilStatus" name="civil_status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Separated">Separated</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contactNumber" class="form-label">Contact Number</label>
                            <input type="tel" id="contactNumber" name="contact_number" class="form-input" placeholder="09XX XXX XXXX" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email (Optional)</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="email@example.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="zone" class="form-label">Zone</label>
                            <select id="zone" name="zone" class="form-select" required>
                                <option value="">Select zone</option>
                                <option value="Zone 1">Zone 1</option>
                                <option value="Zone 2">Zone 2</option>
                                <option value="Zone 3">Zone 3</option>
                                <option value="Zone 4">Zone 4</option>
                                <option value="Zone 5">Zone 5</option>
                                <option value="Zone 6">Zone 6</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="houseNumber" class="form-label">House Number (Optional)</label>
                            <input type="text" id="houseNumber" name="house_number" class="form-input" placeholder="e.g. Blk 1 Lot 2">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="occupation" class="form-label">Occupation</label>
                            <input type="text" id="occupation" name="occupation" class="form-input" placeholder="Enter occupation">
                        </div>
                        <div class="form-group">
                            <label for="voterStatus" class="form-label">Voter Status</label>
                            <select id="voterStatus" name="voter_status" class="form-select">
                                <option value="Registered">Registered</option>
                                <option value="Not Registered">Not Registered</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
                <button type="submit" form="residentForm" class="btn-primary" id="submitBtn">Add Resident</button>
            </div>
        </div>
    </div>

    <!-- Load Firebase v8 SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <!-- Add SweetAlert2 -->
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
        let allResidents = {};
        let filteredResidents = {};
        let currentEditingResidentId = null;
        let isEditMode = false;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadResidents();
            setupEventListeners();

            setTimeout(() => {
                Swal.fire({
                    title: 'Welcome! 👥',
                    text: 'Residents management system is ready!',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }, 800);
        });

        // Load residents from Firebase
        function loadResidents() {
            const residentsRef = database.ref('residents');
            showLoadingAnimation();

            residentsRef.on('value', (snapshot) => {
                if (snapshot.exists()) {
                    allResidents = snapshot.val();
                    filteredResidents = { ...allResidents };
                    displayResidents(filteredResidents);
                } else {
                    allResidents = {};
                    filteredResidents = {};
                    displayNoResidents();
                }
            }, (error) => {
                console.error('Error loading residents:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load residents data.',
                    confirmButtonColor: '#2196f3'
                });
            });
        }

        // Show loading animation
        function showLoadingAnimation() {
            const tbody = document.getElementById('residentsTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="loading-state">
                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <div class="loading-spinner"></div>
                            Loading residents...
                        </div>
                    </td>
                </tr>
            `;
        }

        // Display residents in table
        function displayResidents(residents) {
            const tbody = document.getElementById('residentsTableBody');
            tbody.innerHTML = '';

            if (Object.keys(residents).length === 0) {
                displayNoResidents();
                return;
            }

            let delay = 0;
            for (const key in residents) {
                if (residents.hasOwnProperty(key)) {
                    const resident = residents[key];
                    setTimeout(() => {
                        const row = createResidentRow(key, resident);
                        tbody.appendChild(row);
                    }, delay);
                    delay += 50;
                }
            }
        }

        // Create resident row
        function createResidentRow(residentId, resident) {
            const row = document.createElement('tr');
            row.classList.add('resident-row');
            row.setAttribute('data-resident-id', residentId);

            const age = calculateAge(resident.birthdate);
            const fullName = `${resident.first_name} ${resident.middle_name ? resident.middle_name + ' ' : ''}${resident.last_name}`;
            const address = resident.house_number ? `${resident.zone}, ${resident.house_number}` : resident.zone;

            row.innerHTML = `
                <td>
                    <div class="resident-name">${escapeHtml(fullName)}</div>
                    <div class="resident-info">${escapeHtml(resident.email || 'No email')}</div>
                </td>
                <td>${age} years old</td>
                <td>${escapeHtml(resident.gender)}</td>
                <td>${escapeHtml(resident.contact_number)}</td>
                <td>${escapeHtml(address)}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view-btn" title="View" onclick="viewResident('${residentId}')">👁️</button>
                        <button class="action-btn edit-btn" title="Edit" onclick="editResident('${residentId}')">✏️</button>
                        <button class="action-btn delete-btn" title="Delete" onclick="deleteResident('${residentId}')">🗑️</button>
                    </div>
                </td>
            `;

            return row;
        }

        // Display no residents message
        function displayNoResidents() {
            const tbody = document.getElementById('residentsTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="loading-state">
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
                            <div style="font-size: 48px;">👥</div>
                            <div>No residents found. Click "Add Resident" to add your first resident.</div>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Setup event listeners
        function setupEventListeners() {
            const addResidentBtn = document.getElementById('addResidentBtn');
            const residentModal = document.getElementById('residentModal');
            const closeModalBtn = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelBtn');
            const residentForm = document.getElementById('residentForm');
            const searchInput = document.getElementById('searchInput');
            const zoneFilter = document.getElementById('zoneFilter');
            const ageFilter = document.getElementById('ageFilter');
            const birthdateInput = document.getElementById('birthdate');

            addResidentBtn.addEventListener('click', openAddModal);
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            residentForm.addEventListener('submit', handleFormSubmit);
            searchInput.addEventListener('input', filterResidents);
            zoneFilter.addEventListener('change', filterResidents);
            ageFilter.addEventListener('change', filterResidents);

            // Format birthdate input as MM/DD/YYYY
            birthdateInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
                
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2);
                }
                if (value.length >= 5) {
                    value = value.substring(0, 5) + '/' + value.substring(5, 9);
                }
                
                e.target.value = value;
            });

            residentModal.addEventListener('click', function(e) {
                if (e.target === residentModal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && residentModal.classList.contains('active')) {
                    closeModal();
                }
            });
        }

        // Open add modal
        function openAddModal() {
            isEditMode = false;
            currentEditingResidentId = null;
            document.getElementById('modalTitle').textContent = 'Add New Resident';
            document.getElementById('submitBtn').textContent = 'Add Resident';
            document.getElementById('residentForm').reset();
            document.getElementById('residentModal').classList.add('active');
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                document.getElementById('firstName').focus();
            }, 300);
        }

        // Close modal
        function closeModal() {
            document.getElementById('residentModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('residentForm').reset();
            isEditMode = false;
            currentEditingResidentId = null;
        }

        // Handle form submit
        function handleFormSubmit(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const birthdateValue = formData.get('birthdate').trim();

            // Validate birthdate format MM/DD/YYYY
            const birthdateRegex = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
            if (!birthdateRegex.test(birthdateValue)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Birthdate',
                    text: 'Please enter birthdate in MM/DD/YYYY format.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            const residentData = {
                first_name: formData.get('first_name').trim(),
                last_name: formData.get('last_name').trim(),
                middle_name: formData.get('middle_name').trim(),
                birthdate: birthdateValue,
                gender: formData.get('gender'),
                civil_status: formData.get('civil_status'),
                contact_number: formData.get('contact_number').trim(),
                email: formData.get('email').trim(),
                zone: formData.get('zone'),
                house_number: formData.get('house_number').trim(),
                occupation: formData.get('occupation').trim(),
                voter_status: formData.get('voter_status'),
                barangay: 'Barangay Lagasit',
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString()
            };

            // Validation
            if (!residentData.first_name || !residentData.last_name) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'First name and last name are required.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            if (!residentData.zone) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Please select a zone.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner"></div>Saving...';

            if (isEditMode && currentEditingResidentId) {
                // Update existing resident
                const residentRef = database.ref(`residents/${currentEditingResidentId}`);
                residentRef.update(residentData)
                    .then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Resident information updated successfully!',
                            confirmButtonColor: '#2196f3',
                            timer: 2000
                        });
                        closeModal();
                    })
                    .catch((error) => {
                        console.error('Error updating resident:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: `Failed to update resident: ${error.message}`,
                            confirmButtonColor: '#2196f3'
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    });
            } else {
                // Add new resident
                const residentsRef = database.ref('residents');
                residentsRef.push(residentData)
                    .then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Resident added successfully!',
                            confirmButtonColor: '#2196f3',
                            timer: 2000
                        });
                        closeModal();
                    })
                    .catch((error) => {
                        console.error('Error adding resident:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: `Failed to add resident: ${error.message}`,
                            confirmButtonColor: '#2196f3'
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    });
            }
        }

        // View resident details
        function viewResident(residentId) {
            const resident = allResidents[residentId];
            if (!resident) return;

            const age = calculateAge(resident.birthdate);
            const fullName = `${resident.first_name} ${resident.middle_name ? resident.middle_name + ' ' : ''}${resident.last_name}`;
            const address = resident.house_number ? `${resident.zone}, ${resident.house_number}` : resident.zone;

            Swal.fire({
                title: fullName,
                html: `
                    <div style="text-align: left; margin: 20px 0;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <strong>Age:</strong><br>
                                <span style="color: #666;">${age} years old</span>
                            </div>
                            <div>
                                <strong>Gender:</strong><br>
                                <span style="color: #666;">${resident.gender}</span>
                            </div>
                            <div>
                                <strong>Birthdate:</strong><br>
                                <span style="color: #666;">${formatDate(resident.birthdate)}</span>
                            </div>
                            <div>
                                <strong>Civil Status:</strong><br>
                                <span style="color: #666;">${resident.civil_status}</span>
                            </div>
                            <div>
                                <strong>Contact Number:</strong><br>
                                <span style="color: #666;">${resident.contact_number}</span>
                            </div>
                            <div>
                                <strong>Email:</strong><br>
                                <span style="color: #666;">${resident.email || 'N/A'}</span>
                            </div>
                            <div style="grid-column: 1 / -1;">
                                <strong>Address:</strong><br>
                                <span style="color: #666;">${address}, Barangay Lagasit</span>
                            </div>
                            <div>
                                <strong>Occupation:</strong><br>
                                <span style="color: #666;">${resident.occupation || 'N/A'}</span>
                            </div>
                            <div>
                                <strong>Voter Status:</strong><br>
                                <span style="color: #666;">${resident.voter_status}</span>
                            </div>
                        </div>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#2196f3',
                width: '600px'
            });
        }

        // Edit resident
        function editResident(residentId) {
            const resident = allResidents[residentId];
            if (!resident) return;

            isEditMode = true;
            currentEditingResidentId = residentId;
            document.getElementById('modalTitle').textContent = 'Edit Resident';
            document.getElementById('submitBtn').textContent = 'Update Resident';

            // Fill form with resident data
            document.getElementById('firstName').value = resident.first_name;
            document.getElementById('lastName').value = resident.last_name;
            document.getElementById('middleName').value = resident.middle_name || '';
            document.getElementById('birthdate').value = resident.birthdate;
            document.getElementById('gender').value = resident.gender;
            document.getElementById('civilStatus').value = resident.civil_status;
            document.getElementById('contactNumber').value = resident.contact_number;
            document.getElementById('email').value = resident.email || '';
            document.getElementById('zone').value = resident.zone;
            document.getElementById('houseNumber').value = resident.house_number || '';
            document.getElementById('occupation').value = resident.occupation || '';
            document.getElementById('voterStatus').value = resident.voter_status;

            document.getElementById('residentModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Delete resident
        function deleteResident(residentId) {
            const resident = allResidents[residentId];
            if (!resident) return;

            const fullName = `${resident.first_name} ${resident.middle_name ? resident.middle_name + ' ' : ''}${resident.last_name}`;

            Swal.fire({
                title: 'Are you sure?',
                html: `You are about to delete "<strong>${fullName}</strong>"<br><small>This action cannot be undone!</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d32f2f',
                cancelButtonColor: '#666',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we delete the resident.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const residentRef = database.ref(`residents/${residentId}`);
                    residentRef.remove()
                        .then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Resident has been deleted successfully.',
                                confirmButtonColor: '#2196f3',
                                timer: 2000
                            });
                        })
                        .catch((error) => {
                            console.error('Error deleting resident:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to delete resident. Please try again.',
                                confirmButtonColor: '#2196f3'
                            });
                        });
                }
            });
        }

        // Filter residents
        function filterResidents() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const zoneValue = document.getElementById('zoneFilter').value;
            const ageValue = document.getElementById('ageFilter').value;
            
            filteredResidents = {};

            for (const key in allResidents) {
                if (allResidents.hasOwnProperty(key)) {
                    const resident = allResidents[key];
                    const fullName = `${resident.first_name} ${resident.middle_name || ''} ${resident.last_name}`.toLowerCase();
                    const zone = (resident.zone || '').toLowerCase();
                    const houseNumber = (resident.house_number || '').toLowerCase();
                    const contact = (resident.contact_number || '').toLowerCase();
                    const email = (resident.email || '').toLowerCase();
                    const age = calculateAge(resident.birthdate);

                    // Search term filter
                    const matchesSearch = !searchTerm || 
                        fullName.includes(searchTerm) || 
                        zone.includes(searchTerm) || 
                        houseNumber.includes(searchTerm) ||
                        contact.includes(searchTerm) ||
                        email.includes(searchTerm);

                    // Zone filter
                    const matchesZone = !zoneValue || resident.zone === zoneValue;

                    // Age filter
                    let matchesAge = true;
                    if (ageValue) {
                        if (ageValue === '0-1') {
                            matchesAge = age >= 0 && age <= 1;
                        } else if (ageValue === '2-4') {
                            matchesAge = age >= 2 && age <= 4;
                        } else if (ageValue === '5-12') {
                            matchesAge = age >= 5 && age <= 12;
                        } else if (ageValue === '13-17') {
                            matchesAge = age >= 13 && age <= 17;
                        } else if (ageValue === '18-59') {
                            matchesAge = age >= 18 && age <= 59;
                        } else if (ageValue === '60+') {
                            matchesAge = age >= 60;
                        }
                    }

                    if (matchesSearch && matchesZone && matchesAge) {
                        filteredResidents[key] = resident;
                    }
                }
            }

            displayResidents(filteredResidents);

            if (searchTerm || zoneValue || ageValue) {
                const count = Object.keys(filteredResidents).length;
                Swal.fire({
                    title: `${count} resident(s) found`,
                    icon: 'info',
                    timer: 1500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
        }

        // Utility functions
        function calculateAge(birthdate) {
            // Parse MM/DD/YYYY format
            const parts = birthdate.split('/');
            if (parts.length !== 3) return 0;
            
            const month = parseInt(parts[0]) - 1; // Month is 0-indexed
            const day = parseInt(parts[1]);
            const year = parseInt(parts[2]);
            
            const birthDate = new Date(year, month, day);
            const today = new Date();
            
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            return age;
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            // Return as is if already in MM/DD/YYYY format
            if (dateString.includes('/')) {
                return dateString;
            }
            // Convert from YYYY-MM-DD to MM/DD/YYYY if needed
            try {
                const parts = dateString.split('-');
                if (parts.length === 3) {
                    return `${parts[1]}/${parts[2]}/${parts[0]}`;
                }
                return dateString;
            } catch (error) {
                return 'Invalid date';
            }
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
            return text.toString().replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }
    </script>
@endsection