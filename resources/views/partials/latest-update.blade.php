{{-- Dynamic Announcements Section --}}
<div class="latest-updates-section">
    <div class="container">
        <div class="section-header">
            <h2>Latest Announcements</h2>
        </div>

        <div class="updates-grid" id="announcements-grid">
            {{-- Loading state --}}
            <div class="loading-state" id="announcements-loading">
                <div class="loading-card">
                    <div class="loading-content">
                        <div class="loading-spinner"></div>
                        <p>Loading announcements...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Latest Updates Section Styles */
.latest-updates-section {
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
}

.latest-updates-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.05"><circle cx="30" cy="30" r="4"/></g></g></svg>') repeat;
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
    color: #ffffff;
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
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
    border-radius: 2px;
}

.updates-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    animation: fadeInUp 0.8s ease-out 0.2s both;
}

@media (min-width: 768px) {
    .updates-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1024px) {
    .updates-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.update-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 2rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 220px;
    cursor: pointer;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.update-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
    background-size: 300% 100%;
    animation: gradientShift 3s ease infinite;
}

.update-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    background: rgba(255, 255, 255, 1);
}

.update-card:hover::before {
    animation-duration: 1s;
}

.card-content {
    flex-grow: 1;
    margin-bottom: 1.5rem;
}

.card-content h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1a202c;
    margin: 0 0 1rem 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
    transition: color 0.3s ease;
}

.update-card:hover .card-content h3 {
    color: #667eea;
}

.card-content p {
    color: #4a5568;
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 400;
}

.card-meta {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    margin-top: auto;
    font-size: 0.8rem;
    color: #718096;
    font-weight: 500;
    padding-top: 1rem;
    border-top: 1px solid rgba(113, 128, 150, 0.1);
}

.card-date {
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 600;
}

.calendar-icon {
    width: 1rem;
    height: 1rem;
    margin-right: 0.5rem;
    stroke: #667eea;
    stroke-width: 2;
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
    border: 3px solid rgba(102, 126, 234, 0.1);
    border-top: 3px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes gradientShift {
    0% { background-position: 0% 0%; }
    50% { background-position: 100% 0%; }
    100% { background-position: 0% 0%; }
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

.no-announcements {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 0;
    color: #4a5568;
}

.no-announcements-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 4rem 3rem;
    margin: 0 auto;
    max-width: 500px;
}

.no-announcements h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
}

.no-announcements p {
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

/* Responsive adjustments */
@media (max-width: 640px) {
    .container {
        padding: 0 1rem;
    }
    
    .latest-updates-section {
        padding: 3rem 0;
    }
    
    .section-header {
        margin-bottom: 3rem;
    }
    
    .section-header h2 {
        font-size: 2rem;
    }
    
    .update-card {
        padding: 1.5rem;
        min-height: 200px;
    }
    
    .updates-grid {
        gap: 1.5rem;
    }
    
    .card-content h3 {
        font-size: 1.125rem;
    }
    
    .card-content p {
        font-size: 0.9rem;
    }
}
</style>

<script>
// Announcements loading functionality
async function loadAnnouncements() {
    const announcementsGrid = document.getElementById('announcements-grid');
    const loadingState = document.getElementById('announcements-loading');
    
    try {
        console.log('Loading announcements...');
        
        // Fetch announcements from Firebase
        const announcementsSnapshot = await firebase.database().ref('announcements').once('value');
        const announcementsData = announcementsSnapshot.val() || {};
        
        console.log('Announcements data:', announcementsData);
        
        // Convert to array and filter published announcements
        const announcements = Object.entries(announcementsData)
            .map(([id, data]) => ({ id, ...data }))
            .filter(announcement => announcement.status === 'published');
        
        console.log('Published announcements:', announcements);
        
        // Remove loading state
        if (loadingState) {
            loadingState.remove();
        }
        
        // Check if we have announcements
        if (announcements.length === 0) {
            showNoAnnouncements();
            return;
        }
        
        // Sort by priority: high -> medium -> low -> undefined
        const priorityOrder = { 'high': 0, 'medium': 1, 'low': 2 };
        announcements.sort((a, b) => {
            const priorityA = priorityOrder[a.priority?.toLowerCase()] !== undefined ? priorityOrder[a.priority.toLowerCase()] : 999;
            const priorityB = priorityOrder[b.priority?.toLowerCase()] !== undefined ? priorityOrder[b.priority.toLowerCase()] : 999;
            
            console.log(`Sorting: ${a.title} (${a.priority || 'undefined'}) vs ${b.title} (${b.priority || 'undefined'})`);
            console.log(`Priority values: ${priorityA} vs ${priorityB}`);
            
            // If same priority, sort by created_at (newest first)
            if (priorityA === priorityB) {
                const dateA = new Date(a.created_at);
                const dateB = new Date(b.created_at);
                return dateB - dateA;
            }
            
            return priorityA - priorityB;
        });
        
        console.log('Final sorted announcements:', announcements.map(a => ({ title: a.title, priority: a.priority, created_at: a.created_at })));
        
        // Display announcements
        displayAnnouncements(announcements);
        
    } catch (error) {
        console.error('Error loading announcements:', error);
        showAnnouncementsError();
    }
}

function displayAnnouncements(announcements) {
    const announcementsGrid = document.getElementById('announcements-grid');
    
    const announcementsHtml = announcements.map(announcement => {
        const createdDate = new Date(announcement.created_at);
        const formattedDate = createdDate.toLocaleDateString('en-US', {
            month: 'numeric',
            day: 'numeric',
            year: 'numeric'
        });
        
        return `
            <div class="update-card" onclick="viewAnnouncement('${announcement.id}')">
                <div class="card-content">
                    <h3>${escapeHtml(announcement.title)}</h3>
                    <p>${escapeHtml(announcement.content)}</p>
                </div>
                
                <div class="card-meta">
                    <div class="card-date">
                        <svg class="calendar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Published Date: ${formattedDate}
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    announcementsGrid.innerHTML = announcementsHtml;
}

function showNoAnnouncements() {
    const announcementsGrid = document.getElementById('announcements-grid');
    announcementsGrid.innerHTML = `
        <div class="no-announcements">
            <div class="no-announcements-card">
                <h3>No Announcements</h3>
                <p>There are currently no published announcements. Check back later for updates.</p>
            </div>
        </div>
    `;
}

function showAnnouncementsError() {
    const announcementsGrid = document.getElementById('announcements-grid');
    const loadingState = document.getElementById('announcements-loading');
    
    if (loadingState) {
        loadingState.remove();
    }
    
    announcementsGrid.innerHTML = `
        <div class="error-state">
            <div class="error-card">
                <h3>Unable to Load Announcements</h3>
                <p>Sorry, we couldn't load the announcements at this time. Please try refreshing the page.</p>
            </div>
        </div>
    `;
}

function viewAnnouncement(announcementId) {
    // Increment view count
    incrementAnnouncementViews(announcementId);
    
    // You can add navigation logic here
    // For example: window.location.href = `/announcements/${announcementId}`;
    console.log('Viewing announcement:', announcementId);
}

async function incrementAnnouncementViews(announcementId) {
    try {
        const announcementRef = firebase.database().ref(`announcements/${announcementId}/views`);
        await announcementRef.transaction((currentViews) => {
            return (currentViews || 0) + 1;
        });
    } catch (error) {
        console.error('Error incrementing views:', error);
    }
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Load announcements when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit to ensure Firebase is initialized
    setTimeout(loadAnnouncements, 1000);
});
</script>