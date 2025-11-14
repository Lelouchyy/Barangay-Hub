@extends('layouts.userlayout')

@section('content')
<style>
    .request-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-header h1 {
        font-size: 2.5rem;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .page-header p {
        font-size: 1.125rem;
        color: #6b7280;
    }

    .documents-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .document-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .document-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        border-color: #667eea;
    }

    .doc-icon-large {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 2.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .document-card h3 {
        font-size: 1.5rem;
        color: #1f2937;
        margin-bottom: 1rem;
        text-align: center;
        font-weight: 600;
    }

    .document-card p {
        color: #6b7280;
        text-align: center;
        margin-bottom: 1.5rem;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .proceed-btn {
        width: 100%;
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .proceed-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .proceed-btn:active {
        transform: translateY(0);
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 999999;
        backdrop-filter: blur(5px);
        padding: 1rem;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.4s ease;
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

    .modal-header {
        padding: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px 20px 0 0;
        position: relative;
    }

    .modal-header h2 {
        font-size: 1.75rem;
        margin: 0;
        font-weight: 700;
    }

    .modal-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 0.95rem;
    }

    .modal-close-btn {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #374151;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .form-group label .required {
        color: #ef4444;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.875rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.9375rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-help-text {
        font-size: 0.8125rem;
        color: #6b7280;
        margin-top: 0.375rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-cancel {
        flex: 1;
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #6b7280;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
    }

    .btn-submit {
        flex: 1;
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .verification-modal .modal-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fef3c7;
        font-size: 3rem;
    }

    .verification-modal .modal-body {
        padding: 3rem 2rem;
        text-align: center;
    }

    .verification-modal .modal-body h2 {
        font-size: 1.75rem;
        color: #1f2937;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .verification-modal .modal-body p {
        color: #6b7280;
        font-size: 1.0625rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .modal-buttons {
        display: flex;
        gap: 1rem;
    }

    .verify-now-btn {
        flex: 1;
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .verify-now-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .form-section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 1.5rem 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }

    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2rem;
        }

        .documents-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .document-card {
            padding: 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-header {
            padding: 1.5rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions,
        .modal-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="request-container">
    <div class="page-header">
        <h1>Request a Document</h1>
        <p>Barangay document ready for request</p>
    </div>

    <div class="documents-grid">
        <div class="document-card">
            <div class="doc-icon-large">📄</div>
            <h3>Barangay Clearance</h3>
            <p>Proceed to fill up the form and have a request for Barangay Clearance</p>
            <button class="proceed-btn" onclick="checkVerification('Barangay Clearance')">Proceed</button>
        </div>

        <div class="document-card">
            <div class="doc-icon-large">🎖️</div>
            <h3>Certificate of Indigency</h3>
            <p>Proceed to fill up the form and have a request for Certificate of Indigency</p>
            <button class="proceed-btn" onclick="checkVerification('Certificate of Indigency')">Proceed</button>
        </div>

        <div class="document-card">
            <div class="doc-icon-large">💼</div>
            <h3>Barangay Business Permit</h3>
            <p>Proceed to fill up the form and have a request for Barangay Business Permit</p>
            <button class="proceed-btn" onclick="checkVerification('Barangay Business Permit')">Proceed</button>
        </div>

        <div class="document-card">
            <div class="doc-icon-large">🏢</div>
            <h3>Building Permit</h3>
            <p>Proceed to fill up the form and have a request for Building Permit</p>
            <button class="proceed-btn" onclick="checkVerification('Building Permit')">Proceed</button>
        </div>

        <div class="document-card">
            <div class="doc-icon-large">📇</div>
            <h3>Resident Certificate</h3>
            <p>Proceed to fill up the form and have a request for Resident Certificate</p>
            <button class="proceed-btn" onclick="checkVerification('Resident Certificate')">Proceed</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="requestFormModal">
    <div class="modal-content">
        <div class="modal-header">
            <button class="modal-close-btn" onclick="closeRequestFormModal()">&times;</button>
            <h2 id="formModalTitle">Document Request</h2>
            <p id="formModalSubtitle">Fill up the form below</p>
        </div>
        <div class="modal-body">
            <form id="documentRequestForm">
                <div id="formFields"></div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeRequestFormModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal-overlay verification-modal" id="verificationModal">
    <div class="modal-content">
        <div class="modal-body">
            <div class="modal-icon">⚠️</div>
            <h2>Verification Required</h2>
            <p>Please verify your account before requesting a document.</p>
            <div class="modal-buttons">
                <button class="btn-cancel" onclick="closeVerificationModal()">Cancel</button>
                <button class="verify-now-btn" onclick="openVerifyModal()">Verify Now</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDocument = '';
let currentUserData = null;

const formTemplates = {
    'Barangay Clearance': `
        <div class="form-group">
            <label for="fullName">Full Name <span class="required">*</span></label>
            <input type="text" id="fullName" name="fullName" required>
            <p class="form-help-text">You can edit this if needed</p>
        </div>
        <div class="form-group">
            <label for="address">Zone <span class="required">*</span></label>
            <select id="address" name="address" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="birthDate">Birth Date <span class="required">*</span></label>
                <input type="date" id="birthDate" name="birthDate" required>
            </div>
            <div class="form-group">
                <label for="civilStatus">Civil Status <span class="required">*</span></label>
                <select id="civilStatus" name="civilStatus" required>
                    <option value="">Select...</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="purpose">Purpose <span class="required">*</span></label>
            <textarea id="purpose" name="purpose" placeholder="State the purpose of your request..." required></textarea>
        </div>
    `,
    'Certificate of Indigency': `
        <div class="form-group">
            <label for="fullName">Full Name <span class="required">*</span></label>
            <input type="text" id="fullName" name="fullName" required>
            <p class="form-help-text">You can edit this if needed</p>
        </div>
        <div class="form-group">
            <label for="address">Zone <span class="required">*</span></label>
            <select id="address" name="address" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="monthlyIncome">Monthly Household Income <span class="required">*</span></label>
                <input type="number" id="monthlyIncome" name="monthlyIncome" placeholder="₱" required>
            </div>
            <div class="form-group">
                <label for="dependents">Number of Dependents <span class="required">*</span></label>
                <input type="number" id="dependents" name="dependents" min="0" required>
            </div>
        </div>
        <div class="form-group">
            <label for="purpose">Purpose/Reason for Request <span class="required">*</span></label>
            <select id="purpose" name="purpose" required>
                <option value="">Select reason...</option>
                <option value="Medical Assistance">Medical Assistance</option>
                <option value="Financial Assistance">Financial Assistance</option>
                <option value="Educational Assistance">Educational Assistance</option>
                <option value="Legal Matters">Legal Matters</option>
                <option value="Others">Others</option>
            </select>
        </div>
        <div class="form-group">
            <label for="additionalInfo">Additional Information</label>
            <textarea id="additionalInfo" name="additionalInfo" placeholder="Provide more details if needed..."></textarea>
        </div>
    `,
    'Barangay Business Permit': `
        <h3 class="form-section-title">Business Owner Information</h3>
        <div class="form-group">
            <label for="ownerName">Business Owner Name <span class="required">*</span></label>
            <input type="text" id="ownerName" name="ownerName" required>
            <p class="form-help-text">You can edit this if needed</p>
        </div>
        <div class="form-group">
            <label for="ownerAddress">Owner's Zone <span class="required">*</span></label>
            <select id="ownerAddress" name="ownerAddress" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <h3 class="form-section-title">Business Information</h3>
        <div class="form-group">
            <label for="businessName">Business Name <span class="required">*</span></label>
            <input type="text" id="businessName" name="businessName" required>
        </div>
        <div class="form-group">
            <label for="businessAddress">Business Zone <span class="required">*</span></label>
            <select id="businessAddress" name="businessAddress" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <div class="form-group">
            <label for="businessType">Type of Business <span class="required">*</span></label>
            <select id="businessType" name="businessType" required>
                <option value="">Select type...</option>
                <option value="Retail">Retail Store</option>
                <option value="Restaurant">Restaurant/Food Service</option>
                <option value="Service">Service Business</option>
                <option value="Manufacturing">Manufacturing</option>
                <option value="Online">Online Business</option>
                <option value="Others">Others</option>
            </select>
        </div>
        <div class="form-group">
            <label for="businessNature">Nature of Business <span class="required">*</span></label>
            <textarea id="businessNature" name="businessNature" placeholder="Describe your business activities..." required></textarea>
        </div>
    `,
    'Building Permit': `
        <h3 class="form-section-title">Property Owner Information</h3>
        <div class="form-group">
            <label for="ownerName">Property Owner Name <span class="required">*</span></label>
            <input type="text" id="ownerName" name="ownerName" required>
            <p class="form-help-text">You can edit this if needed</p>
        </div>
        <div class="form-group">
            <label for="contactNumber">Contact Number <span class="required">*</span></label>
            <input type="tel" id="contactNumber" name="contactNumber" required>
        </div>
        <h3 class="form-section-title">Property & Construction Details</h3>
        <div class="form-group">
            <label for="propertyAddress">Property Zone <span class="required">*</span></label>
            <select id="propertyAddress" name="propertyAddress" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <div class="form-group">
            <label for="constructionType">Type of Construction <span class="required">*</span></label>
            <select id="constructionType" name="constructionType" required>
                <option value="">Select type...</option>
                <option value="New Construction">New Construction</option>
                <option value="Renovation">Renovation</option>
                <option value="Repair">Repair</option>
                <option value="Addition">Addition/Extension</option>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="floorArea">Floor Area (sq.m) <span class="required">*</span></label>
                <input type="number" id="floorArea" name="floorArea" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="numberOfFloors">Number of Floors <span class="required">*</span></label>
                <input type="number" id="numberOfFloors" name="numberOfFloors" min="1" required>
            </div>
        </div>
        <div class="form-group">
            <label for="estimatedCost">Estimated Cost <span class="required">*</span></label>
            <input type="number" id="estimatedCost" name="estimatedCost" placeholder="₱" required>
        </div>
        <div class="form-group">
            <label for="purpose">Purpose/Description of Project <span class="required">*</span></label>
            <textarea id="purpose" name="purpose" placeholder="Describe the construction project..." required></textarea>
        </div>
    `,
    'Resident Certificate': `
        <div class="form-group">
            <label for="fullName">Full Name <span class="required">*</span></label>
            <input type="text" id="fullName" name="fullName" required>
            <p class="form-help-text">You can edit this if needed</p>
        </div>
        <div class="form-group">
            <label for="address">Zone <span class="required">*</span></label>
            <select id="address" name="address" required>
                <option value="">Select Zone...</option>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="birthDate">Birth Date <span class="required">*</span></label>
                <input type="date" id="birthDate" name="birthDate" required>
            </div>
            <div class="form-group">
                <label for="civilStatus">Civil Status <span class="required">*</span></label>
                <select id="civilStatus" name="civilStatus" required>
                    <option value="">Select...</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="residencyLength">Length of Residency <span class="required">*</span></label>
            <input type="text" id="residencyLength" name="residencyLength" placeholder="e.g., 5 years" required>
        </div>
        <div class="form-group">
            <label for="purpose">Purpose <span class="required">*</span></label>
            <textarea id="purpose" name="purpose" placeholder="State the purpose of your request..." required></textarea>
        </div>
    `
};

function checkVerification(documentType) {
    currentDocument = documentType;
    const userId = sessionStorage.getItem('userId');

    if (!userId) {
        Swal.fire({
            icon: 'error',
            title: 'Not Logged In',
            text: 'Please log in to request documents',
            confirmButtonColor: '#667eea'
        });
        return;
    }

    if (typeof firebase === 'undefined' || !firebase.database) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'System error. Please refresh the page.',
            confirmButtonColor: '#667eea'
        });
        return;
    }

    firebase.database().ref('users/' + userId).once('value')
        .then(snapshot => {
            const userData = snapshot.val();
            
            if (!userData) {
                Swal.fire({
                    icon: 'error',
                    title: 'User Not Found',
                    text: 'Unable to verify your account status',
                    confirmButtonColor: '#667eea'
                });
                return;
            }

            currentUserData = userData;
            const accountStatus = userData.accountStatus;

            if (accountStatus === 'approved') {
                openRequestFormModal(documentType, userData);
            } else if (accountStatus === 'pending') {
                Swal.fire({
                    icon: 'info',
                    title: 'Verification Pending',
                    text: 'Your account verification is still pending. Please wait for admin approval.',
                    confirmButtonColor: '#667eea'
                });
            } else if (accountStatus === 'rejected') {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Rejected',
                    text: 'Your account verification was rejected. Please contact the administrator.',
                    confirmButtonColor: '#667eea'
                });
            } else {
                openVerificationRequiredModal();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to check verification status',
                confirmButtonColor: '#667eea'
            });
        });
}

function openRequestFormModal(documentType, userData) {
    document.getElementById('formModalTitle').textContent = documentType;
    document.getElementById('formModalSubtitle').textContent = 'Fill up the form below';
    document.getElementById('formFields').innerHTML = formTemplates[documentType];
    
    const fullName = `${userData.firstName || ''} ${userData.middleName || ''} ${userData.lastName || ''}`.trim();
    const fullNameField = document.getElementById('fullName');
    const ownerNameField = document.getElementById('ownerName');
    const addressField = document.getElementById('address');
    const ownerAddressField = document.getElementById('ownerAddress');
    
    if (fullNameField) fullNameField.value = fullName;
    if (ownerNameField) ownerNameField.value = fullName;
    if (addressField && userData.address) addressField.value = userData.address;
    if (ownerAddressField && userData.address) ownerAddressField.value = userData.address;
    
    document.getElementById('requestFormModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeRequestFormModal() {
    document.getElementById('requestFormModal').classList.remove('active');
    document.body.style.overflow = 'auto';
    document.getElementById('documentRequestForm').reset();
}

document.getElementById('documentRequestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const userId = sessionStorage.getItem('userId');
    const formData = new FormData(e.target);
    const requestData = {
        userId: userId,
        documentType: currentDocument,
        status: 'pending',
        requestedAt: new Date().toISOString(),
        userEmail: currentUserData.email || ''
    };
    
    formData.forEach((value, key) => {
        requestData[key] = value;
    });
    
    Swal.fire({
        title: 'Submitting Request...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    firebase.database().ref('document_requests').push(requestData)
        .then(() => {
            closeRequestFormModal();
            Swal.fire({
                icon: 'success',
                title: 'Request Submitted!',
                html: `Your request for <strong>${currentDocument}</strong> has been submitted successfully.<br><br>You will be notified once it's processed.`,
                confirmButtonColor: '#667eea',
                timer: 4000
            });
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Submission Failed',
                text: 'Failed to submit request. Please try again.',
                confirmButtonColor: '#667eea'
            });
        });
});

function openVerificationRequiredModal() {
    document.getElementById('verificationModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeVerificationModal() {
    document.getElementById('verificationModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function openVerifyModal() {
    closeVerificationModal();
    const verifyBtn = document.getElementById('verifyBtn');
    if (verifyBtn) {
        verifyBtn.click();
    }
}

document.querySelectorAll('.modal-overlay').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            if (this.id === 'verificationModal') {
                closeVerificationModal();
            } else if (this.id === 'requestFormModal') {
                closeRequestFormModal();
            }
        }
    });
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const verificationModal = document.getElementById('verificationModal');
        const requestFormModal = document.getElementById('requestFormModal');
        
        if (verificationModal.classList.contains('active')) {
            closeVerificationModal();
        } else if (requestFormModal.classList.contains('active')) {
            closeRequestFormModal();
        }
    }
});
</script>
@endsection 