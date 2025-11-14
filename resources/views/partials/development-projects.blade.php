{{-- Dynamic Development Projects Section --}}
<div class="development-projects-section">
    <div class="container">
        <div class="section-header">
            <h2>Development Projects</h2>
        </div>

        <div class="projects-grid" id="projects-grid">
            {{-- Loading state --}}
            <div class="loading-state" id="projects-loading">
                <div class="loading-card">
                    <div class="loading-content">
                        <div class="loading-spinner"></div>
                        <p>Loading projects...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div id="progressModal" class="modal-overlay" onclick="closeModal(event)">
    <div class="modal-container">
      
        <div class="modal-header">
            <h2 id="modalProjectTitle">Project Progress</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-content">
            <div id="modalProgressImages" class="progress-images-container">
                <!-- Progress images will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
    /* Development Projects Section Styles */
    .development-projects-section {
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .development-projects-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.03"><rect width="4" height="4"/></g></g></svg>') repeat;
        pointer-events: none;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1rem;
        position: relative;
        z-index: 1;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
        animation: fadeInUp 0.8s ease-out;
    }

    .section-header h2 {
        font-size: 3rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 1rem 0;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.02em;
        position: relative;
    }

    .section-header h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        border-radius: 2px;
    }

    .projects-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    @media (min-width: 768px) {
        .projects-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .projects-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .project-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 2rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 420px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .project-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #00c6ff, #0072ff, #00c6ff);
        background-size: 200% 100%;
        animation: gradientShift 3s ease infinite;
    }

    .project-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        background: rgba(255, 255, 255, 1);
    }

    .project-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 1rem;
    }

    .project-header h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        line-height: 1.3;
        letter-spacing: -0.01em;
        flex: 1;
    }

    .status-badge {
        padding: 0.375rem 0.875rem;
        border-radius: 25px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .status-badge.ongoing {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #ffffff;
    }

    .status-badge.completed {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: #ffffff;
    }

    .status-badge.delayed {
        background: linear-gradient(135deg, #ff9a9e, #fecfef);
        color: #d63384;
    }

    .status-badge.planning {
        background: linear-gradient(135deg, #a8edea, #fed6e3);
        color: #6c757d;
    }

    .project-description {
        color: #4a5568;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0 0 1.5rem 0;
        flex-grow: 1;
        min-height: 60px;
        font-weight: 400;
    }

    .project-dates {
        display: flex;
        align-items: center;
        color: #718096;
        font-size: 0.8rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
        background: rgba(79, 172, 254, 0.1);
        padding: 0.5rem 0.75rem;
        border-radius: 10px;
        border-left: 3px solid #4facfe;
    }

    .calendar-icon {
        width: 1rem;
        height: 1rem;
        margin-right: 0.5rem;
        stroke: #4facfe;
        stroke-width: 2;
    }

    .progress-section {
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: rgba(79, 172, 254, 0.05);
        border-radius: 15px;
        border: 1px solid rgba(79, 172, 254, 0.1);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .progress-header span {
        font-size: 0.875rem;
        font-weight: 600;
        color: #2d3748;
    }

    .progress-percentage {
        font-weight: 700;
        color: #4facfe;
        font-size: 1rem;
    }

    .progress-bar {
        width: 100%;
        height: 10px;
        background-color: rgba(79, 172, 254, 0.2);
        border-radius: 5px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #4facfe, #00f2fe);
        border-radius: 5px;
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
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: progressShine 2s ease-in-out infinite;
    }

    .progress-fill.completed {
        background: linear-gradient(90deg, #11998e, #38ef7d);
    }

    .modal-overlay {
        font-size: 0.8rem;
    }

    /* Loading states */
    .loading-state {
        grid-column: 1 / -1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 4rem 0;
    }

    .loading-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 3rem 2rem;
        text-align: center;
        min-width: 280px;
    }

    .loading-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
    }

    .loading-content p {
        color: #4a5568;
        font-weight: 500;
        font-size: 1.1rem;
        margin: 0;
    }

    .loading-spinner {
        width: 3rem;
        height: 3rem;
        border: 3px solid rgba(79, 172, 254, 0.1);
        border-top: 3px solid #4facfe;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 0%;
        }

        50% {
            background-position: 100% 0%;
        }

        100% {
            background-position: 0% 0%;
        }
    }

    @keyframes progressShine {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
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

    .no-projects {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 0;
    }

    .no-projects-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 4rem 3rem;
        margin: 0 auto;
        max-width: 500px;
    }

    .no-projects h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .no-projects p {
        color: #4a5568;
        font-size: 1rem;
        line-height: 1.6;
    }

    /* Error state */
    .error-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 0;
    }

    .error-card {
        background: rgba(254, 242, 242, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(254, 202, 202, 0.3);
        border-radius: 20px;
        padding: 3rem 2rem;
        margin: 0 auto;
        max-width: 500px;
        box-shadow: 0 8px 32px rgba(220, 38, 38, 0.1);
    }

    .error-card h3 {
        color: #dc2626;
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .error-card p {
        color: #991b1b;
        font-size: 1rem;
        line-height: 1.6;
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease-in-out;
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-container {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 90vw;
        max-height: 90vh;
        width: 800px;
        overflow: hidden;
        transform: scale(0.8) translateY(50px);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 10000;
    }

    .modal-overlay.active .modal-container {
        transform: scale(1) translateY(0);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 2rem 2rem 1rem;
        border-bottom: 1px solid rgba(79, 172, 254, 0.2);
        background: rgba(79, 172, 254, 0.05);
        position: relative;
        /* Add this */
    }

    .modal-header h2 {
        color: #1a202c;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: -0.01em;
        padding-right: 50px;
        /* Space for the close button */
        line-height: 1.3;
        word-wrap: break-word;
    }

    .modal-close {
        position: absolute;
        /* Use absolute positioning */
        top: 2rem;
        right: 2rem;
        background: none;
        border: none;
        font-size: 2rem;
        color: #718096;
        cursor: pointer;
        padding: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
        z-index: 10;
        /* Ensure it's on top */
    }

    .modal-close:hover {
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        transform: rotate(90deg);
    }

    .modal-content {
        padding: 2rem;
        max-height: 70vh;
        overflow-y: auto;
    }

    .progress-images-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .progress-item {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(79, 172, 254, 0.2);
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .progress-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .progress-item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 1rem;
    }

    .progress-date {
        font-size: 0.9rem;
        color: #4facfe;
        font-weight: 600;
        background: rgba(79, 172, 254, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 25px;
        border: 1px solid rgba(79, 172, 254, 0.2);
    }

    .progress-updates {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .progress-update {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: #2d3748;
        background: rgba(79, 172, 254, 0.05);
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-weight: 500;
    }

    .progress-update.money {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .progress-update.progress {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    /* Updated Images Section Styles */
    .images-section {
        margin-top: 2rem;
        border-top: 2px solid rgba(79, 172, 254, 0.1);
        padding-top: 2rem;
    }

    .images-title {
        color: #1a202c;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .images-title::before {
        content: '📸';
        font-size: 1.1rem;
    }

    .progress-images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .progress-image-container {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .progress-image {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        aspect-ratio: 16/10;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        border: 2px solid rgba(79, 172, 254, 0.1);
    }

    .progress-image:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
        border-color: rgba(79, 172, 254, 0.3);
    }

    .progress-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .progress-image:hover img {
        transform: scale(1.05);
    }

    .image-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
        color: white;
        padding: 1rem;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .progress-image:hover .image-overlay {
        transform: translateY(0);
    }

    .image-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .image-info .filename {
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.2;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
    }

    .image-info .upload-date {
        font-size: 0.7rem;
        line-height: 1.2;
        opacity: 0.9;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
    }

    .image-caption {
        background: rgba(79, 172, 254, 0.05);
        padding: 0.75rem;
        border-radius: 10px;
        border-left: 3px solid rgba(79, 172, 254, 0.3);
    }

    .caption-filename {
        font-size: 0.9rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .caption-date {
        font-size: 0.75rem;
        color: #718096;
        font-weight: 500;
    }

    .no-images-placeholder {
        text-align: center;
        padding: 3rem 2rem;
        color: #718096;
        background: rgba(79, 172, 254, 0.05);
        border-radius: 15px;
        border: 2px dashed rgba(79, 172, 254, 0.2);
        margin-top: 2rem;
    }

    .no-images-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .no-images-placeholder p {
        font-size: 1rem;
        margin-bottom: 0.5rem;
        color: #4a5568;
        font-weight: 600;
    }

    .no-images-placeholder small {
        font-size: 0.85rem;
        line-height: 1.4;
    }

    .image-error-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: #f7fafc;
        color: #718096;
        font-size: 0.85rem;
        text-align: center;
        padding: 1rem;
        border: 2px dashed #e2e8f0;
    }

    .image-error-placeholder::before {
        content: '🖼️';
        font-size: 2rem;
        margin-bottom: 0.5rem;
        opacity: 0.5;
    }

    .no-progress-data {
        text-align: center;
        padding: 3rem 2rem;
        color: #718096;
    }

    .no-progress-data h3 {
        color: #4a5568;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .no-progress-data p {
        font-size: 1rem;
        line-height: 1.6;
    }

    /* Image Lightbox */
    .image-lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 1100;
        align-items: center;
        justify-content: center;
    }

    .image-lightbox.active {
        display: flex;
    }

    .lightbox-image {
        max-width: 90%;
        max-height: 90%;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .lightbox-close {
        position: absolute;
        top: 2rem;
        right: 2rem;
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        font-size: 2rem;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* Responsive adjustments for modal */
    @media (max-width: 640px) {
        .modal-container {
            width: 95vw;
            max-height: 95vh;
        }

        .modal-header {
            padding: 1.5rem 1.5rem 1rem;
        }

        .modal-content {
            padding: 1.5rem;
        }

        .progress-images-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .progress-item-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .images-title {
            font-size: 1rem;
        }

        .progress-image {
            aspect-ratio: 4/3;
        }

        .image-caption {
            padding: 0.5rem;
        }

        .caption-filename {
            font-size: 0.85rem;
        }

        .caption-date {
            font-size: 0.7rem;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .container {
            padding: 0 1rem;
        }

        .development-projects-section {
            padding: 3rem 0;
        }

        .section-header {
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2rem;
        }

        .project-card {
            padding: 1.5rem;
            min-height: 380px;
        }

        .projects-grid {
            gap: 1.5rem;
        }

        .project-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .budget-row {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .budget-section {
            margin: 1rem -0.25rem 0;
        }
    }

    /* Add these styles to your existing <style> section */

/* Comments Section Styles */
.comments-section {
    margin-top: 2.5rem;
    border-top: 2px solid rgba(79, 172, 254, 0.2);
    padding-top: 2rem;
}

.comments-title {
    color: #1a202c;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Comment Input Container */
.comment-input-container {
    background: linear-gradient(135deg, rgba(79, 172, 254, 0.08) 0%, rgba(0, 242, 254, 0.05) 100%);
    border: 2px solid rgba(79, 172, 254, 0.2);
    border-radius: 20px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 16px rgba(79, 172, 254, 0.1);
}

.user-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid rgba(79, 172, 254, 0.2);
    border-radius: 12px;
    font-size: 0.95rem;
    font-family: inherit;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.user-input:focus {
    outline: none;
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    background: white;
}

.comment-textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid rgba(79, 172, 254, 0.2);
    border-radius: 12px;
    font-size: 0.95rem;
    font-family: inherit;
    resize: vertical;
    min-height: 80px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.comment-textarea:focus {
    outline: none;
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    background: white;
}

.comment-input-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1rem;
    gap: 1rem;
}

.comment-tips {
    color: #718096;
    font-size: 0.85rem;
}

.submit-comment-btn {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.submit-comment-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(79, 172, 254, 0.4);
}

.submit-comment-btn:active {
    transform: translateY(0);
}

.submit-comment-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* Comments List */
.comments-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.comment-item {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(79, 172, 254, 0.15);
    border-radius: 15px;
    padding: 1.25rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.comment-item:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border-color: rgba(79, 172, 254, 0.3);
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
    gap: 1rem;
}

.comment-user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex: 1;
}

.comment-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(79, 172, 254, 0.3);
}

.comment-user-name {
    font-weight: 700;
    color: #2d3748;
    font-size: 0.95rem;
}

.comment-date {
    font-size: 0.75rem;
    color: #718096;
    margin-top: 0.15rem;
}

.comment-actions {
    display: flex;
    gap: 0.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.comment-item:hover .comment-actions {
    opacity: 1;
}

.comment-action-btn {
    background: rgba(79, 172, 254, 0.1);
    border: 1px solid rgba(79, 172, 254, 0.2);
    border-radius: 8px;
    padding: 0.4rem 0.6rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.comment-action-btn:hover {
    background: rgba(79, 172, 254, 0.2);
    transform: scale(1.1);
}

.comment-action-btn.delete:hover {
    background: rgba(220, 38, 38, 0.1);
    border-color: rgba(220, 38, 38, 0.3);
}

.comment-text {
    color: #4a5568;
    line-height: 1.6;
    font-size: 0.95rem;
    white-space: pre-wrap;
    word-wrap: break-word;
}

/* No Comments Placeholder */
.no-comments-placeholder {
    text-align: center;
    padding: 3rem 2rem;
    color: #718096;
    background: rgba(79, 172, 254, 0.05);
    border-radius: 15px;
    border: 2px dashed rgba(79, 172, 254, 0.2);
}

.no-comments-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.no-comments-placeholder p {
    font-size: 1rem;
    margin-bottom: 0.5rem;
    color: #4a5568;
    font-weight: 600;
}

.no-comments-placeholder small {
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Error Message */
.error-message {
    text-align: center;
    padding: 2rem;
    color: #dc2626;
    background: rgba(220, 38, 38, 0.05);
    border: 1px solid rgba(220, 38, 38, 0.2);
    border-radius: 12px;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .comments-section {
        margin-top: 2rem;
        padding-top: 1.5rem;
    }

    .comments-title {
        font-size: 1.1rem;
    }

    .comment-input-container {
        padding: 1rem;
    }

    .comment-input-footer {
        flex-direction: column;
        align-items: stretch;
    }

    .submit-comment-btn {
        width: 100%;
        padding: 0.875rem;
    }

    .comment-item {
        padding: 1rem;
    }

    .comment-header {
        flex-direction: column;
        gap: 0.75rem;
    }

    .comment-actions {
        opacity: 1;
        align-self: flex-end;
    }

    .comment-avatar {
        width: 36px;
        height: 36px;
        font-size: 1rem;
    }

    .comment-user-name {
        font-size: 0.9rem;
    }

    .comment-text {
        font-size: 0.9rem;
    }
}

.admin-reply-container {
    margin-top: 1rem;
    padding: 1rem;
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.08), rgba(33, 203, 243, 0.05));
    border-left: 4px solid #2196f3;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(33, 150, 243, 0.1);
}

.admin-reply-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    gap: 1rem;
}

.admin-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #2196f3, #1976d2);
    color: white;
    padding: 0.5rem 0.875rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
    letter-spacing: 0.3px;
}

.admin-badge svg {
    width: 16px;
    height: 16px;
    stroke-width: 2.5;
}

.admin-reply-date {
    font-size: 0.75rem;
    color: #1976d2;
    font-weight: 600;
    background: rgba(33, 150, 243, 0.1);
    padding: 0.4rem 0.75rem;
    border-radius: 15px;
}

.admin-reply-text {
    color: #2d3748;
    line-height: 1.6;
    font-size: 0.95rem;
    white-space: pre-wrap;
    word-wrap: break-word;
    padding: 0.5rem 0;
    font-weight: 500;
}

/* Responsive adjustments for admin replies */
@media (max-width: 640px) {
    .admin-reply-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .admin-reply-container {
        padding: 0.875rem;
    }
    
    .admin-badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.75rem;
    }
    
    .admin-reply-text {
        font-size: 0.9rem;
    }
}

</style>

<script>
    // Projects loading functionality
    async function loadProjects() {
        const projectsGrid = document.getElementById('projects-grid');
        const loadingState = document.getElementById('projects-loading');

        try {
            console.log('Loading projects...');

            // Fetch projects from Firebase
            const projectsSnapshot = await firebase.database().ref('projects').once('value');
            const projectsData = projectsSnapshot.val() || {};

            console.log('Projects data:', projectsData);

            // Convert to array
            const projects = Object.entries(projectsData)
                .map(([id, data]) => ({
                    id,
                    ...data
                }));

            console.log('Projects array:', projects);

            // Remove loading state
            if (loadingState) {
                loadingState.remove();
            }

            // Check if we have projects
            if (projects.length === 0) {
                showNoProjects();
                return;
            }

            // Sort by status priority (ongoing > planning > completed > delayed)
            const statusOrder = {
                'ongoing': 0,
                'planning': 1,
                'completed': 2,
                'delayed': 3
            };
            projects.sort((a, b) => {
                const statusA = statusOrder[a.status?.toLowerCase()] !== undefined ? statusOrder[a.status
                    .toLowerCase()] : 4;
                const statusB = statusOrder[b.status?.toLowerCase()] !== undefined ? statusOrder[b.status
                    .toLowerCase()] : 4;

                // If same status, sort by progress (higher first)
                if (statusA === statusB) {
                    return (b.progress || 0) - (a.progress || 0);
                }

                return statusA - statusB;
            });

            // Display projects
            displayProjects(projects);

        } catch (error) {
            console.error('Error loading projects:', error);
            showProjectsError();
        }
    }

    function displayProjects(projects) {
        const projectsGrid = document.getElementById('projects-grid');

        const projectsHtml = projects.map(project => {
            const startDate = project.start_date ? new Date(project.start_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'numeric',
                day: 'numeric'
            }) : 'N/A';

            const endDate = project.end_date ? new Date(project.end_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'numeric',
                day: 'numeric'
            }) : 'N/A';

            const progress = project.progress || 0;
            const status = project.status || 'planning';
            const statusClass = status.toLowerCase();

            return `
            <div class="project-card" onclick="viewProject('${project.id}')">
                <div class="project-header">
                    <h3>${escapeHtml(project.title || 'Untitled Project')}</h3>
                    <span class="status-badge ${statusClass}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>
                </div>
                
                <p class="project-description">${escapeHtml(project.description || 'No description available.')}</p>
                
                <div class="project-dates">
                    <svg class="calendar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    ${startDate} - ${endDate}
                </div>
                
                <div class="progress-section">
                    <div class="progress-header">
                        <span>Project Progress</span>
                        <span class="progress-percentage">${progress}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill ${status === 'completed' ? 'completed' : ''}" style="width: ${progress}%"></div>
                    </div>
                </div>
            </div>
        `;
        }).join('');

        projectsGrid.innerHTML = projectsHtml;
    }

    function showNoProjects() {
        const projectsGrid = document.getElementById('projects-grid');
        projectsGrid.innerHTML = `
        <div class="no-projects">
            <div class="no-projects-card">
                <h3>No Projects</h3>
                <p>There are currently no development projects to display. Check back later for updates.</p>
            </div>
        </div>
    `;
    }

    function showProjectsError() {
        const projectsGrid = document.getElementById('projects-grid');
        const loadingState = document.getElementById('projects-loading');

        if (loadingState) {
            loadingState.remove();
        }

        projectsGrid.innerHTML = `
        <div class="error-state">
            <div class="error-card">
                <h3>Unable to Load Projects</h3>
                <p>Sorry, we couldn't load the development projects at this time. Please try refreshing the page.</p>
            </div>
        </div>
    `;
    }

    function viewProject(projectId) {
        console.log('Clicking project:', projectId);
        openProgressModal(projectId);
    }

  // Add this to your existing code - Enhanced Modal with Comments Section

// Update the openProgressModal function to include comments
async function openProgressModal(projectId) {
    console.log('Opening modal for project:', projectId);

    try {
        const modal = document.getElementById('progressModal');
        const modalTitle = document.getElementById('modalProjectTitle');
        const progressContainer = document.getElementById('modalProgressImages');

        if (!modal) {
            console.error('Modal element not found');
            return;
        }

        // Set modal title and show loading
        modalTitle.textContent = 'Loading Project Progress...';
        progressContainer.innerHTML = `
            <div style="text-align: center; padding: 2rem;">
                <div class="loading-spinner" style="margin: 0 auto 1rem;"></div>
                <p>Loading progress updates...</p>
            </div>
        `;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';

        // Get project data
        const projectSnapshot = await firebase.database().ref(`projects/${projectId}`).once('value');
        const projectData = projectSnapshot.val();

        if (!projectData) {
            console.error('Project not found');
            progressContainer.innerHTML = `
                <div class="no-progress-data">
                    <h3>Project Not Found</h3>
                    <p>Could not find project data.</p>
                </div>
            `;
            return;
        }

        modalTitle.textContent = `${projectData.title} - Progress Updates`;

        // Get images HTML
        const imagesHtml = await displayProjectImages(projectData, projectId);
        
        // Get comments HTML
        const commentsHtml = await displayProjectComments(projectId);

        // Display everything
        progressContainer.innerHTML = `
            <div class="progress-item">
                <div class="progress-item-header">
                    <div class="progress-date">Project Information</div>
                </div>
                <div class="progress-updates">
                    <div class="progress-update">
                        📋 Status: ${projectData.status || 'Unknown'}
                    </div>
                    <div class="progress-update progress">
                        📈 Progress: ${projectData.progress || 0}%
                    </div>
                </div>
                <div style="margin-top: 1rem; padding: 1rem; background: rgba(79, 172, 254, 0.1); border-radius: 10px;">
                    <strong>Description:</strong><br>
                    ${escapeHtml(projectData.description || 'No description available.')}
                </div>
                ${imagesHtml}
                ${commentsHtml}
            </div>
        `;

        // Setup comment listeners
        setupCommentListeners(projectId);

    } catch (error) {
        console.error('Error in openProgressModal:', error);
        const progressContainer = document.getElementById('modalProgressImages');
        if (progressContainer) {
            progressContainer.innerHTML = `
                <div class="no-progress-data">
                    <h3>Error Loading Progress</h3>
                    <p>Error: ${error.message}</p>
                </div>
            `;
        }
    }
}

// Display comments section
async function displayProjectComments(projectId) {
    try {
        const commentsSnapshot = await firebase.database().ref(`projects/${projectId}/comments`).once('value');
        const commentsData = commentsSnapshot.val() || {};
        
        const comments = Object.entries(commentsData)
            .map(([id, data]) => ({ id, ...data }))
            .sort((a, b) => (b.timestamp || 0) - (a.timestamp || 0));

        const commentsHtml = comments.map(comment => {
            const date = comment.timestamp ? 
                new Date(comment.timestamp).toLocaleString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) : 'Unknown date';

            const userName = escapeHtml(comment.userName || 'Anonymous');
            const commentText = escapeHtml(comment.text || '');

            // Check if admin has replied
            const adminReplyHtml = comment.adminReply ? `
                <div class="admin-reply-container">
                    <div class="admin-reply-header">
                        <div class="admin-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Admin Reply
                        </div>
                        <div class="admin-reply-date">
                            ${comment.adminReplyTimestamp ? 
                                new Date(comment.adminReplyTimestamp).toLocaleString('en-US', {
                                    month: 'short',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                }) : ''}
                        </div>
                    </div>
                    <div class="admin-reply-text">${escapeHtml(comment.adminReply)}</div>
                </div>
            ` : '';

            return `
                <div class="comment-item" data-comment-id="${comment.id}">
                    <div class="comment-header">
                        <div class="comment-user-info">
                            <div class="comment-avatar">${userName.charAt(0).toUpperCase()}</div>
                            <div>
                                <div class="comment-user-name">${userName}</div>
                                <div class="comment-date">${date}</div>
                            </div>
                        </div>
                    </div>
                    <div class="comment-text">${commentText}</div>
                    ${adminReplyHtml}
                </div>
            `;
        }).join('');

        return `
            <div class="comments-section">
                <h4 class="comments-title">💬 Comments & Discussion (${comments.length})</h4>
                
                <div class="comment-input-container">
                    <input type="text" id="userNameInput" class="user-input" placeholder="Your name" />
                    <textarea id="commentInput" class="comment-textarea" placeholder="Share your thoughts about this project..." rows="3"></textarea>
                    <div class="comment-input-footer">
                        <div class="comment-tips">
                            <small>💡 Be constructive and respectful</small>
                        </div>
                        <button id="submitCommentBtn" class="submit-comment-btn">
                            Post Comment
                        </button>
                    </div>
                </div>

                <div class="comments-list" id="commentsList">
                    ${comments.length > 0 ? commentsHtml : `
                        <div class="no-comments-placeholder">
                            <div class="no-comments-icon">💭</div>
                            <p>No comments yet</p>
                            <small>Be the first to share your thoughts!</small>
                        </div>
                    `}
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error loading comments:', error);
        return `
            <div class="comments-section">
                <h4 class="comments-title">💬 Comments</h4>
                <div class="error-message">Unable to load comments</div>
            </div>
        `;
    }
}
// Setup comment event listeners
function setupCommentListeners(projectId) {
    const submitBtn = document.getElementById('submitCommentBtn');
    const commentInput = document.getElementById('commentInput');
    const userNameInput = document.getElementById('userNameInput');

    if (submitBtn) {
        submitBtn.onclick = () => submitComment(projectId);
    }

    if (commentInput) {
        commentInput.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 'Enter') {
                submitComment(projectId);
            }
        });
    }
}

// Submit comment
async function submitComment(projectId) {
    const commentInput = document.getElementById('commentInput');
    const userNameInput = document.getElementById('userNameInput');
    const submitBtn = document.getElementById('submitCommentBtn');

    const commentText = commentInput.value.trim();
    const userName = userNameInput.value.trim() || 'Anonymous';

    if (!commentText) {
        alert('Please enter a comment');
        return;
    }

    try {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Posting...';

        const newComment = {
            text: commentText,
            userName: userName,
            timestamp: Date.now(),
            userEmail: '', // You can add Firebase Auth here if needed
        };

        await firebase.database().ref(`projects/${projectId}/comments`).push(newComment);

        // Clear inputs
        commentInput.value = '';
        
        // Reload comments
        const commentsHtml = await displayProjectComments(projectId);
        const progressContainer = document.getElementById('modalProgressImages');
        const commentsSection = progressContainer.querySelector('.comments-section');
        
        if (commentsSection) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = commentsHtml;
            commentsSection.replaceWith(tempDiv.firstElementChild);
            setupCommentListeners(projectId);
        }

        submitBtn.textContent = 'Post Comment';
    } catch (error) {
        console.error('Error submitting comment:', error);
        alert('Failed to post comment. Please try again.');
        submitBtn.textContent = 'Post Comment';
    } finally {
        submitBtn.disabled = false;
    }
}

// Edit comment
async function editComment(projectId, commentId) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    const commentTextElement = commentElement.querySelector('.comment-text');
    const currentText = commentTextElement.textContent;

    const newText = prompt('Edit your comment:', currentText);
    
    if (newText && newText.trim() && newText !== currentText) {
        try {
            await firebase.database().ref(`projects/${projectId}/comments/${commentId}`).update({
                text: newText.trim(),
                editedAt: Date.now()
            });

            // Reload comments
            const commentsHtml = await displayProjectComments(projectId);
            const progressContainer = document.getElementById('modalProgressImages');
            const commentsSection = progressContainer.querySelector('.comments-section');
            
            if (commentsSection) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = commentsHtml;
                commentsSection.replaceWith(tempDiv.firstElementChild);
                setupCommentListeners(projectId);
            }
        } catch (error) {
            console.error('Error editing comment:', error);
            alert('Failed to edit comment');
        }
    }
}

// Delete comment
async function deleteComment(projectId, commentId) {
    if (confirm('Are you sure you want to delete this comment?')) {
        try {
            await firebase.database().ref(`projects/${projectId}/comments/${commentId}`).remove();

            // Reload comments
            const commentsHtml = await displayProjectComments(projectId);
            const progressContainer = document.getElementById('modalProgressImages');
            const commentsSection = progressContainer.querySelector('.comments-section');
            
            if (commentsSection) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = commentsHtml;
                commentsSection.replaceWith(tempDiv.firstElementChild);
                setupCommentListeners(projectId);
            }
        } catch (error) {
            console.error('Error deleting comment:', error);
            alert('Failed to delete comment');
        }
    }
}
    async function displayProjectImages(projectData, projectId) {
        console.log('Checking for project images...');
        console.log('Project data images:', projectData.images);

        // Check if project has images in the nested structure
        if (projectData.images && typeof projectData.images === 'object') {
            console.log('Found nested images structure');

            const imageEntries = Object.entries(projectData.images);
            console.log('Image entries:', imageEntries);

            if (imageEntries.length > 0) {
                const imagesHtml = imageEntries.map(([imageId, imageData]) => {
                    console.log('Processing image:', imageId, imageData);

                    const uploadDate = imageData.uploaded_at ?
                        new Date(imageData.uploaded_at).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : 'Unknown date';

                    const imageUrl = imageData.data || imageData.url || '';
                    const filename = imageData.filename || 'Untitled';

                    // Properly escape the image URL and attributes to prevent HTML injection
                    const escapedImageUrl = escapeHtml(imageUrl);
                    const escapedFilename = escapeHtml(filename);
                    const escapedUploadDate = escapeHtml(uploadDate);

                    return `
                    <div class="progress-image-container">
                        <div class="progress-image">
                            <img src="${escapedImageUrl}" alt="${escapedFilename}" loading="lazy" 
                                 onerror="handleImageError(this, '${escapedFilename}')">
                            <div class="image-overlay">
                                <div class="image-info">
                                    <small class="filename">${escapedFilename}</small>
                                    <small class="upload-date">${escapedUploadDate}</small>
                                </div>
                            </div>
                        </div>
                        <div class="image-caption">
                            <div class="caption-filename">${escapedFilename}</div>
                            <div class="caption-date">${escapedUploadDate}</div>
                        </div>
                    </div>
                `;
                }).join('');

                return `
                <div class="images-section">
                    <h4 class="images-title">Project Images (${imageEntries.length})</h4>
                    <div class="progress-images-grid">${imagesHtml}</div>
                </div>
            `;
            }
        }

        // Fallback: check if images is a simple array (for backward compatibility)
        if (Array.isArray(projectData.images) && projectData.images.length > 0) {
            console.log('Found simple images array');

            const imagesHtml = projectData.images.map((imageUrl, index) => {
                const escapedImageUrl = escapeHtml(imageUrl);
                return `
                <div class="progress-image-container">
                    <div class="progress-image" onclick="openImageLightbox('${escapedImageUrl}')" 
                         title="Click to view full size">
                        <img src="${escapedImageUrl}" alt="Project Image ${index + 1}" loading="lazy" 
                             onerror="handleImageError(this, 'Project Image ${index + 1}')">
                    </div>
                    <div class="image-caption">
                        <div class="caption-filename">Project Image ${index + 1}</div>
                    </div>
                </div>
            `;
            }).join('');

            return `
            <div class="images-section">
                <h4 class="images-title">Project Images (${projectData.images.length})</h4>
                <div class="progress-images-grid">${imagesHtml}</div>
            </div>
        `;
        }

        console.log('No images found');
        return `
        <div class="no-images-placeholder">
            <div class="no-images-icon">📷</div>
            <p>No project images available yet.</p>
            <small>Images will appear here when uploaded to the project.</small>
        </div>
    `;
    }

    function closeModal(event) {
        console.log('Closing modal');

        if (event && event.target !== event.currentTarget && !event.target.classList.contains('modal-close')) {
            return;
        }

        const modal = document.getElementById('progressModal');
        const lightbox = document.getElementById('imageLightbox');

        if (modal) {
            modal.classList.remove('active');
        }
        if (lightbox) {
            lightbox.classList.remove('active');
        }

        document.body.style.overflow = '';
    }

    function openImageLightbox(imageUrl) {
        console.log('Opening image lightbox:', imageUrl);

        // Create lightbox if it doesn't exist
        let lightbox = document.getElementById('imageLightbox');
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.id = 'imageLightbox';
            lightbox.className = 'image-lightbox';
            lightbox.innerHTML = `
            <button class="lightbox-close" onclick="closeImageLightbox()">&times;</button>
            <img class="lightbox-image" src="" alt="Progress Image">
        `;
            lightbox.onclick = function(e) {
                if (e.target === lightbox) {
                    closeImageLightbox();
                }
            };
            document.body.appendChild(lightbox);
        }

        const lightboxImage = lightbox.querySelector('.lightbox-image');
        lightboxImage.src = imageUrl;

        lightbox.classList.add('active');
    }

    function closeImageLightbox() {
        console.log('Closing image lightbox');
        const lightbox = document.getElementById('imageLightbox');
        if (lightbox) {
            lightbox.classList.remove('active');
        }
    }

    // Add keyboard event listeners
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
            closeImageLightbox();
        }
    });

    function handleImageError(imgElement, filename) {
        const container = imgElement.parentElement;
        container.innerHTML = `
        <div class="image-error-placeholder">
            <div>Image not available</div>
            <small>${filename}</small>
        </div>
    `;
    }
    window.testModal = function() {
        console.log('Testing modal...');
        const modal = document.getElementById('progressModal');
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            document.getElementById('modalProjectTitle').textContent = 'Test Modal';
            document.getElementById('modalProgressImages').innerHTML = '<p>Test content</p>';
        } else {
            console.error('Modal not found');
        }
    };

    function formatCurrency(amount) {
        return new Intl.NumberFormat('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount);
    }

    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Load projects when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit to ensure Firebase is initialized
        setTimeout(loadProjects, 1000);
    });
</script>