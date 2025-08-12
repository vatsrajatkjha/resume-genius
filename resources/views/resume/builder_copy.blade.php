<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Professional Resume Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800" id="mainBody">

<div class="min-h-screen">
    <!-- Header -->
    <header class="bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold">AI Professional Resume Builder</h1>
                        <p class="text-blue-100">Powered by Gemini AI • Create ATS-Optimized Resumes</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button id="themeToggleBtn" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-moon mr-2"></i>Dark Mode
                    </button>
                    <button id="showResumeListBtn" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-list mr-2"></i>My Resumes
                    </button>
                    <button id="generatePDFBtn" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-download mr-2"></i>Download PDF
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Resume List Modal -->
    <div id="resumeListModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl mx-4 max-h-[80vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">My Resumes</h3>
                <button id="closeResumeListModalBtn" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="resumeListContainer" class="space-y-3">
                <!-- Resumes will be loaded here via AJAX -->
            </div>
        </div>
    </div>

    <!-- ATS Score Modal -->
    <div id="atsScoreModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg p-6 w-full max-w-3xl mx-4 max-h-[80vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">ATS Score Analysis</h3>
                <button id="closeAtsModalBtn" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="atsScoreContent">
                <!-- ATS analysis will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Resume Form - Left Column -->
            <div class="xl:col-span-1">
                <div class="sticky top-8 space-y-6">

                    <!-- Personal Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-user mr-2 text-blue-600"></i>Personal Information
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input type="text" id="fullNameInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                    <input type="email" id="emailInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="tel" id="phoneInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <textarea id="addressInput" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                    <input type="url" id="websiteInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                                    <input type="url" id="linkedinInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">GitHub</label>
                                    <input type="url" id="githubInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Target Role & Experience -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-bullseye mr-2 text-blue-600"></i>Target Position
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Target Role</label>
                                <input type="text" id="targetRoleInput" placeholder="e.g., Software Engineer, Marketing Manager" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Experience Level</label>
                                <select id="experienceLevelSelect" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="Entry">Entry Level</option>
                                    <option value="Mid">Mid Level</option>
                                    <option value="Senior">Senior Level</option>
                                    <option value="Executive">Executive Level</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Style</label>
                                <select id="templateSelect" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="modern">Modern</option>
                                    <option value="classic">Classic</option>
                                    <option value="creative">Creative</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Summary -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-file-text mr-2 text-blue-600"></i>Professional Summary
                        </h2>
                        <textarea id="professionalSummaryInput" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Your AI-generated summary will appear here..."></textarea>
                        <div class="flex justify-end mt-2">
                            <button id="generateSummaryBtn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-semibold">
                                <i class="fas fa-magic mr-2"></i><span class="btn-text">Generate with AI</span>
                            </button>
                        </div>
                    </div>

                    <!-- Skills -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-tools mr-2 text-blue-600"></i>Skills
                        </h2>
                        <div class="space-y-3">
                            <div id="skillsList" class="flex flex-wrap gap-2">
                                <!-- Skills will be populated here by JS -->
                            </div>
                            <div class="flex space-x-2">
                                <input type="text" id="newSkillInput" placeholder="Add a skill" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <button id="addSkillBtn" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button id="generateSkillsBtn" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                                    <i class="fas fa-magic"></i><span class="btn-text ml-1">AI</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>Education
                        </h2>
                        <div class="space-y-6">
                            <div id="educationList">
                                <!-- Education entries will be added here -->
                            </div>
                            <button id="addEducationBtn" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
                                <i class="fas fa-plus mr-2"></i>Add Education
                            </button>
                        </div>
                    </div>

                    <!-- Save/Update Buttons -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex space-x-3">
                            <button id="saveResumeBtn" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">
                                <i class="fas fa-save mr-2"></i><span class="btn-text">Save Resume</span>
                            </button>
                            <button id="analyzeResumeBtn" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 font-semibold">
                                <i class="fas fa-chart-line mr-2"></i><span class="btn-text">Analyze</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Work Experience & Preview - Right Columns -->
            <div class="xl:col-span-2 space-y-6">

                <!-- Work Experience -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">
                            <i class="fas fa-briefcase mr-2 text-blue-600"></i>Work Experience
                        </h2>
                        <button id="addWorkExperienceBtn" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
                            <i class="fas fa-plus mr-2"></i>Add Experience
                        </button>
                    </div>

                    <div id="workExperienceList" class="space-y-6">
                        <!-- Work experiences will be added here -->
                    </div>
                </div>

                <!-- Resume Preview -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">
                        <i class="fas fa-eye mr-2 text-blue-600"></i>Resume Preview
                    </h2>
                    <div class="border rounded-lg p-6 bg-gray-50 min-h-[600px]">
                        <div class="text-center mb-6">
                            <h1 class="text-2xl font-bold text-gray-800" id="previewFullName">Your Name</h1>
                            <div class="text-gray-600 mt-2" id="previewEmail">your.email@example.com</div>
                            <div class="text-gray-600" id="previewPhone">Your Phone</div>
                            <div class="text-gray-600" id="previewAddress"></div>
                            <div class="flex justify-center space-x-4 mt-2">
                                <span id="previewWebsite"></span>
                                <span id="previewLinkedin"></span>
                                <span id="previewGithub"></span>
                            </div>
                        </div>

                        <div id="professionalSummaryPreview" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-2">Professional Summary</h2>
                            <p class="text-gray-700" id="previewSummary"></p>
                        </div>

                        <div id="workExperiencePreview" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Work Experience</h2>
                            <div id="previewWorkExperience" class="space-y-4">
                                <!-- Work experience preview will be rendered here -->
                            </div>
                        </div>

                        <div id="skillsPreview" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Skills</h2>
                            <div id="previewSkills" class="flex flex-wrap gap-2">
                                <!-- Skills preview will be rendered here -->
                            </div>
                        </div>

                        <div id="educationPreview" class="mt-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Education</h2>
                            <div id="previewEducation" class="space-y-4">
                                <!-- Education preview will be rendered here -->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// === RESUME STATE MANAGEMENT ===
const resumeState = {
    id: null,
    full_name: '',
    email: '',
    phone: '',
    address: '',
    website: '',
    linkedin: '',
    github: '',
    target_role: '',
    experience_level: 'Entry',
    template: 'modern',
    professional_summary: '',
    skills: [],
    education: [],
    work_experiences: []
};

// Global loading states
const loadingStates = {
    summary: false,
    skills: false,
    analyze: false,
    save: false,
    pdf: false
};

// === UTILITY FUNCTIONS ===
function showLoading(buttonId, text = 'Loading...') {
    const btn = document.getElementById(buttonId);
    if (btn) {
        btn.disabled = true;
        const textSpan = btn.querySelector('.btn-text');
        if (textSpan) {
            textSpan.textContent = text;
        }
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = 'fas fa-spinner fa-spin mr-2';
        }
    }
}

function hideLoading(buttonId, text, iconClass = 'fas fa-magic mr-2') {
    const btn = document.getElementById(buttonId);
    if (btn) {
        btn.disabled = false;
        const textSpan = btn.querySelector('.btn-text');
        if (textSpan) {
            textSpan.textContent = text;
        }
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = iconClass;
        }
    }
}

function showNotification(message, type = 'success') {
    // Create notification
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white`;
    notification.textContent = message;
    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// === CSRF TOKEN ===
function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// === PREVIEW UPDATE FUNCTION ===
function updatePreview() {
    // Personal Information
    document.getElementById('previewFullName').textContent = resumeState.full_name || 'Your Name';
    document.getElementById('previewEmail').textContent = resumeState.email || 'your.email@example.com';
    document.getElementById('previewPhone').textContent = resumeState.phone || 'Your Phone';
    document.getElementById('previewAddress').textContent = resumeState.address || '';

    // URLs
    const websiteEl = document.getElementById('previewWebsite');
    const linkedinEl = document.getElementById('previewLinkedin');
    const githubEl = document.getElementById('previewGithub');

    websiteEl.innerHTML = resumeState.website ? `<a href="${resumeState.website}" class="text-blue-600">${resumeState.website}</a>` : '';
    linkedinEl.innerHTML = resumeState.linkedin ? `<a href="${resumeState.linkedin}" class="text-blue-600">LinkedIn</a>` : '';
    githubEl.innerHTML = resumeState.github ? `<a href="${resumeState.github}" class="text-blue-600">GitHub</a>` : '';

    // Professional Summary
    document.getElementById('previewSummary').textContent = resumeState.professional_summary || '';

    // Skills
    const skillsList = document.getElementById('previewSkills');
    skillsList.innerHTML = '';
    resumeState.skills.forEach(skill => {
        const span = document.createElement('span');
        span.className = 'bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm';
        span.textContent = skill;
        skillsList.appendChild(span);
    });

    // Education
    const educationList = document.getElementById('previewEducation');
    educationList.innerHTML = '';
    resumeState.education.forEach(edu => {
        const div = document.createElement('div');
        div.className = 'border-l-4 border-blue-500 pl-4';
        div.innerHTML = `
            <div class="font-semibold text-gray-800">${edu.degree || ''}${edu.field_of_study ? ' in ' + edu.field_of_study : ''}</div>
            <div class="text-gray-600">${edu.institution || ''}</div>
            <div class="text-sm text-gray-500">${formatDateRange(edu.start_date, edu.end_date)}</div>
            ${edu.gpa ? `<div class="text-gray-700">GPA: ${edu.gpa}</div>` : ''}
            ${edu.achievements ? `<div class="text-gray-700">${edu.achievements}</div>` : ''}
        `;
        educationList.appendChild(div);
    });

    // Work Experience
    const workExpList = document.getElementById('previewWorkExperience');
    workExpList.innerHTML = '';
    resumeState.work_experiences.forEach(exp => {
        const div = document.createElement('div');
        div.className = 'border-l-4 border-blue-500 pl-4';
        div.innerHTML = `
            <div class="font-semibold text-gray-800">${exp.job_title || ''}</div>
            <div class="text-gray-600">${exp.company || ''}${exp.location ? ' - ' + exp.location : ''}</div>
            <div class="text-sm text-gray-500">${formatDateRange(exp.start_date, exp.end_date, exp.is_current)}</div>
            <div class="text-gray-700 mt-2">${exp.description || ''}</div>
            ${exp.team_size ? `<div class="text-sm text-gray-500">Team Size: ${exp.team_size}</div>` : ''}
            ${exp.budget_managed ? `<div class="text-sm text-gray-500">Budget: $${exp.budget_managed}</div>` : ''}
        `;
        workExpList.appendChild(div);
    });
}

function formatDateRange(startDate, endDate, isCurrent = false) {
    const start = startDate || '';
    const end = isCurrent ? 'Present' : (endDate || '');
    if (!start && !end) return '';
    if (start && end) return `${start} - ${end}`;
    return start || end;
}

// === FORM FIELD LISTENERS ===
function setupFormListeners() {
    const fields = [
        ['fullNameInput', 'full_name'],
        ['emailInput', 'email'],
        ['phoneInput', 'phone'],
        ['addressInput', 'address'],
        ['websiteInput', 'website'],
        ['linkedinInput', 'linkedin'],
        ['githubInput', 'github'],
        ['targetRoleInput', 'target_role'],
        ['experienceLevelSelect', 'experience_level'],
        ['templateSelect', 'template'],
        ['professionalSummaryInput', 'professional_summary']
    ];

    fields.forEach(([elementId, stateKey]) => {
        const element = document.getElementById(elementId);
        if (element) {
            element.addEventListener('input', (e) => {
                resumeState[stateKey] = e.target.value;
                updatePreview();
            });
        }
    });
}

// === SKILLS MANAGEMENT ===
function setupSkillsLogic() {
    const addSkillBtn = document.getElementById('addSkillBtn');
    const skillInput = document.getElementById('newSkillInput');
    const generateSkillsBtn = document.getElementById('generateSkillsBtn');

    if (addSkillBtn && skillInput) {
        addSkillBtn.addEventListener('click', addSkill);
        skillInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                addSkill();
            }
        });
    }

    if (generateSkillsBtn) {
        generateSkillsBtn.addEventListener('click', generateSkills);
    }

    if (analyzeResumeBtn) {
        analyzeResumeBtn.addEventListener('click', analyzeResume);
    }

    if (generatePDFBtn) {
        generatePDFBtn.addEventListener('click', generatePDF);
    }

    if (saveResumeBtn) {
        saveResumeBtn.addEventListener('click', saveResume);
    }
}

// === INITIALIZATION ===
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing AI Resume Builder...');

    // Setup all components
    setupFormListeners();
    setupSkillsLogic();
    setupEducationLogic();
    setupWorkExperienceLogic();
    setupEventListeners();
    setupModals();
    setupThemeToggle();

    // Initial preview update
    updatePreview();

    console.log('AI Resume Builder initialized successfully!');
});

// === GLOBAL FUNCTIONS (for onclick handlers) ===
window.removeSkill = removeSkill;
window.removeEducation = removeEducation;
window.updateEducationField = updateEducationField;
window.removeWorkExperience = removeWorkExperience;
window.updateWorkExpField = updateWorkExpField;
window.improveDescription = improveDescription;
window.loadResume = loadResume;
window.duplicateResume = duplicateResume;
window.deleteResume = deleteResume;

// === ERROR HANDLING ===
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
    showNotification('An unexpected error occurred. Please refresh and try again.', 'error');
});

window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
    showNotification('An unexpected error occurred. Please refresh and try again.', 'error');
});
</script>

<style>
/* Dark mode styles */
.dark {
    background-color: #1a1a1a;
    color: #e5e5e5;
}

.dark .bg-white {
    background-color: #2d2d2d;
}

.dark .bg-gray-50 {
    background-color: #252525;
}

.dark .text-gray-800 {
    color: #e5e5e5;
}

.dark .text-gray-700 {
    color: #d1d1d1;
}

.dark .text-gray-600 {
    color: #b8b8b8;
}

.dark .text-gray-500 {
    color: #9f9f9f;
}

.dark .border-gray-300 {
    border-color: #4a4a4a;
}

.dark .shadow-md {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
}

/* Loading animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.fa-spin {
    animation: spin 1s linear infinite;
}

/* Custom scrollbar for dark mode */
.dark ::-webkit-scrollbar {
    width: 8px;
}

.dark ::-webkit-scrollbar-track {
    background: #2d2d2d;
}

.dark ::-webkit-scrollbar-thumb {
    background: #4a4a4a;
    border-radius: 4px;
}

.dark ::-webkit-scrollbar-thumb:hover {
    background: #5a5a5a;
}

/* Improved form styling */
input:focus, textarea:focus, select:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.dark input, .dark textarea, .dark select {
    background-color: #3a3a3a;
    border-color: #5a5a5a;
    color: #e5e5e5;
}

.dark input:focus, .dark textarea:focus, .dark select:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

/* Button hover effects */
button:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

button:active {
    transform: translateY(0);
}

button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* Modal animations */
.modal-enter {
    opacity: 0;
    transform: scale(0.9);
}

.modal-enter-active {
    opacity: 1;
    transform: scale(1);
    transition: all 0.2s ease;
}

/* Notification styles */
.notification {
    animation: slideInRight 0.3s ease;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Skills styling */
#skillsList .bg-blue-100 {
    transition: all 0.2s ease;
}

#skillsList .bg-blue-100:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Preview section styling */
.preview-section {
    transition: all 0.3s ease;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .grid-cols-3 {
        grid-template-columns: 1fr;
    }

    .sticky {
        position: relative;
    }
}

/* Print styles for PDF generation */
@media print {
    .no-print {
        display: none;
    }

    body {
        background: white;
        color: black;
    }

    .container {
        max-width: none;
    }
}
</style>

</body>
</html>('click', generateSkills);
    }

    renderSkillsList();
}

function addSkill() {
    const skillInput = document.getElementById('newSkillInput');
    const skill = skillInput.value.trim();
    if (skill && !resumeState.skills.includes(skill)) {
        resumeState.skills.push(skill);
        skillInput.value = '';
        renderSkillsList();
        updatePreview();
    }
}

function removeSkill(index) {
    resumeState.skills.splice(index, 1);
    renderSkillsList();
    updatePreview();
}

function renderSkillsList() {
    const skillsList = document.getElementById('skillsList');
    if (!skillsList) return;

    skillsList.innerHTML = '';
    resumeState.skills.forEach((skill, index) => {
        const span = document.createElement('span');
        span.className = 'bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center';
        span.innerHTML = `
            ${skill}
            <button onclick="removeSkill(${index})" class="ml-2 text-blue-600 hover:text-blue-800">
                <i class="fas fa-times text-xs"></i>
            </button>
        `;
        skillsList.appendChild(span);
    });
}

// === EDUCATION MANAGEMENT ===
function setupEducationLogic() {
    const addEducationBtn = document.getElementById('addEducationBtn');
    if (addEducationBtn) {
        addEducationBtn.addEventListener('click', addEducation);
    }
    renderEducationList();
}

function addEducation() {
    resumeState.education.push({
        degree: '',
        institution: '',
        field_of_study: '',
        start_date: '',
        end_date: '',
        gpa: '',
        achievements: ''
    });
    renderEducationList();
    updatePreview();
}

function removeEducation(index) {
    resumeState.education.splice(index, 1);
    renderEducationList();
    updatePreview();
}

function renderEducationList() {
    const educationList = document.getElementById('educationList');
    if (!educationList) return;

    educationList.innerHTML = '';
    resumeState.education.forEach((edu, index) => {
        const div = document.createElement('div');
        div.className = 'border rounded-lg p-4 bg-gray-50';
        div.innerHTML = `
            <div class="flex justify-between items-start mb-2">
                <h3 class="font-semibold text-lg">Education #${index + 1}</h3>
                <button onclick="removeEducation(${index})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Degree *</label>
                    <input type="text" value="${edu.degree}" onchange="updateEducationField(${index}, 'degree', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Institution *</label>
                    <input type="text" value="${edu.institution}" onchange="updateEducationField(${index}, 'institution', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Field of Study</label>
                    <input type="text" value="${edu.field_of_study}" onchange="updateEducationField(${index}, 'field_of_study', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">GPA</label>
                    <input type="text" value="${edu.gpa}" onchange="updateEducationField(${index}, 'gpa', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" value="${edu.start_date}" onchange="updateEducationField(${index}, 'start_date', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" value="${edu.end_date}" onchange="updateEducationField(${index}, 'end_date', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Achievements (comma separated)</label>
                <input type="text" value="${edu.achievements}" onchange="updateEducationField(${index}, 'achievements', this.value)" placeholder="e.g. Dean's List, Scholarship" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        `;
        educationList.appendChild(div);
    });
}

function updateEducationField(index, field, value) {
    if (resumeState.education[index]) {
        resumeState.education[index][field] = value;
        updatePreview();
    }
}

// === WORK EXPERIENCE MANAGEMENT ===
function setupWorkExperienceLogic() {
    const addWorkExpBtn = document.getElementById('addWorkExperienceBtn');
    if (addWorkExpBtn) {
        addWorkExpBtn.addEventListener('click', addWorkExperience);
    }
    renderWorkExperienceList();
}

function addWorkExperience() {
    resumeState.work_experiences.push({
        job_title: '',
        company: '',
        location: '',
        start_date: '',
        end_date: '',
        is_current: false,
        description: '',
        team_size: '',
        budget_managed: '',
        improving: false
    });
    renderWorkExperienceList();
    updatePreview();
}

function removeWorkExperience(index) {
    resumeState.work_experiences.splice(index, 1);
    renderWorkExperienceList();
    updatePreview();
}

function renderWorkExperienceList() {
    const workExpList = document.getElementById('workExperienceList');
    if (!workExpList) return;

    workExpList.innerHTML = '';
    resumeState.work_experiences.forEach((exp, index) => {
        const div = document.createElement('div');
        div.className = 'border rounded-lg p-4 bg-gray-50';
        div.innerHTML = `
            <div class="flex justify-between items-start mb-4">
                <h3 class="font-semibold text-lg">Work Experience #${index + 1}</h3>
                <button onclick="removeWorkExperience(${index})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Job Title *</label>
                    <input type="text" value="${exp.job_title}" onchange="updateWorkExpField(${index}, 'job_title', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company *</label>
                    <input type="text" value="${exp.company}" onchange="updateWorkExpField(${index}, 'company', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <input type="text" value="${exp.location}" onchange="updateWorkExpField(${index}, 'location', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                    <input type="date" value="${exp.start_date}" onchange="updateWorkExpField(${index}, 'start_date', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" value="${exp.end_date}" onchange="updateWorkExpField(${index}, 'end_date', this.value)" ${exp.is_current ? 'disabled' : ''} class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" ${exp.is_current ? 'checked' : ''} onchange="updateWorkExpField(${index}, 'is_current', this.checked)" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Currently working here</span>
                </label>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                <textarea rows="4" onchange="updateWorkExpField(${index}, 'description', this.value)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">${exp.description}</textarea>
                <div class="flex justify-end mt-2">
                    <button onclick="improveDescription(${index})" id="improveBtn${index}" class="bg-gray-600 text-white px-3 py-1 rounded-md hover:bg-gray-700 text-xs font-semibold">
                        <i class="fas fa-magic mr-1"></i><span class="btn-text">Improve with AI</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Team Size</label>
                    <input type="number" value="${exp.team_size}" onchange="updateWorkExpField(${index}, 'team_size', this.value)" min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Budget Managed ($)</label>
                    <input type="number" value="${exp.budget_managed}" onchange="updateWorkExpField(${index}, 'budget_managed', this.value)" min="0" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        `;
        workExpList.appendChild(div);
    });
}

function updateWorkExpField(index, field, value) {
    if (resumeState.work_experiences[index]) {
        resumeState.work_experiences[index][field] = value;

        // If is_current is checked, clear end_date and re-render
        if (field === 'is_current' && value) {
            resumeState.work_experiences[index].end_date = '';
            renderWorkExperienceList();
        }

        updatePreview();
    }
}

// === AI FUNCTIONS ===
async function generateSummary() {
    if (loadingStates.summary) return;

    const experiences = resumeState.work_experiences
        .map(exp => exp.description)
        .filter(desc => desc.trim());

    if (experiences.length === 0) {
        showNotification('Please add at least one work experience description.', 'error');
        return;
    }

    loadingStates.summary = true;
    showLoading('generateSummaryBtn', 'Generating...');

    try {
        const response = await fetch('{{ route("ai.summary") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                experiences: experiences,
                target_role: resumeState.target_role,
                experience_level: resumeState.experience_level
            })
        });

        const data = await response.json();
        if (data.success && data.summary) {
            resumeState.professional_summary = data.summary;
            document.getElementById('professionalSummaryInput').value = data.summary;
            updatePreview();
            showNotification('Professional summary generated successfully!');
        } else {
            throw new Error(data.message || 'Failed to generate summary');
        }
    } catch (error) {
        console.error('Error generating summary:', error);
        showNotification('Error generating summary. Please try again.', 'error');
    } finally {
        loadingStates.summary = false;
        hideLoading('generateSummaryBtn', 'Generate with AI');
    }
}

async function improveDescription(index) {
    const experience = resumeState.work_experiences[index];

    if (!experience.job_title || !experience.description) {
        showNotification('Please provide both job title and description.', 'error');
        return;
    }

    if (experience.improving) return;

    experience.improving = true;
    showLoading(`improveBtn${index}`, 'Improving...');

    try {
        const response = await fetch('{{ route("ai.description") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                job_title: experience.job_title,
                description: experience.description,
                target_role: resumeState.target_role,
                company: experience.company
            })
        });

        const data = await response.json();
        if (data.success && data.description) {
            experience.description = data.description;
            renderWorkExperienceList();
            updatePreview();
            showNotification('Job description improved successfully!');
        } else {
            throw new Error(data.message || 'Failed to improve description');
        }
    } catch (error) {
        console.error('Error improving description:', error);
        showNotification('Error improving description. Please try again.', 'error');
    } finally {
        experience.improving = false;
        hideLoading(`improveBtn${index}`, 'Improve with AI');
    }
}

async function generateSkills() {
    if (loadingStates.skills) return;

    const experiences = resumeState.work_experiences
        .map(exp => exp.description)
        .filter(desc => desc.trim());

    if (experiences.length === 0) {
        showNotification('Please add at least one work experience description.', 'error');
        return;
    }

    loadingStates.skills = true;
    showLoading('generateSkillsBtn', 'Generating...');

    try {
        const response = await fetch('{{ route("ai.skills") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                experiences: experiences,
                target_role: resumeState.target_role,
                experience_level: resumeState.experience_level
            })
        });

        const data = await response.json();
        if (data.success && data.skills) {
            resumeState.skills = [...new Set([...resumeState.skills, ...data.skills])]; // Merge and deduplicate
            renderSkillsList();
            updatePreview();
            showNotification('Skills generated successfully!');
        } else {
            throw new Error(data.message || 'Failed to generate skills');
        }
    } catch (error) {
        console.error('Error generating skills:', error);
        showNotification('Error generating skills. Please try again.', 'error');
    } finally {
        loadingStates.skills = false;
        hideLoading('generateSkillsBtn', 'AI');
    }
}

async function analyzeResume() {
    if (loadingStates.analyze) return;

    if (!resumeState.full_name || !resumeState.email) {
        showNotification('Please fill in basic information first.', 'error');
        return;
    }

    loadingStates.analyze = true;
    showLoading('analyzeResumeBtn', 'Analyzing...');

    try {
        const response = await fetch('{{ route("ai.analyze") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                resume_data: resumeState
            })
        });

        const data = await response.json();
        if (data.success && data.analysis) {
            showATSModal(data.analysis);
            showNotification('Resume analysis completed!');
        } else {
            throw new Error(data.message || 'Failed to analyze resume');
        }
    } catch (error) {
        console.error('Error analyzing resume:', error);
        showNotification('Error analyzing resume. Please try again.', 'error');
    } finally {
        loadingStates.analyze = false;
        hideLoading('analyzeResumeBtn', 'Analyze', 'fas fa-chart-line mr-2');
    }
}

// === SAVE/LOAD FUNCTIONS ===
async function saveResume() {
    if (loadingStates.save) return;

    if (!resumeState.full_name || !resumeState.email) {
        showNotification('Please fill in at least your name and email.', 'error');
        return;
    }

    loadingStates.save = true;
    showLoading('saveResumeBtn', 'Saving...');

    const url = resumeState.id
        ? '{{ route("ai-resume.update", ["resume" => "__ID__"]) }}'.replace('__ID__', resumeState.id)
        : '{{ route("ai-resume.store") }}';
    const method = resumeState.id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify(resumeState)
        });

        const data = await response.json();
        if (data.success) {
            if (!resumeState.id && data.resume && data.resume.id) {
                resumeState.id = data.resume.id;
            }
            showNotification('Resume saved successfully!');
            await loadResumeList(); // Refresh the resume list
        } else {
            throw new Error(data.message || 'Failed to save resume');
        }
    } catch (error) {
        console.error('Error saving resume:', error);
        showNotification('Error saving resume. Please try again.', 'error');
    } finally {
        loadingStates.save = false;
        hideLoading('saveResumeBtn', 'Save Resume', 'fas fa-save mr-2');
    }
}

async function loadResume(id) {
    try {
        const response = await fetch('{{ route("ai-resume.show", ["resume" => "__ID__"]) }}'.replace('__ID__', id));
        const data = await response.json();

        if (data.success && data.resume) {
            resumeState.id = data.resume.id;
            resumeState.full_name = data.resume.full_name || '';
            resumeState.email = data.resume.email || '';
            resumeState.phone = data.resume.phone || '';
            resumeState.address = data.resume.address || '';
            resumeState.website = data.resume.website || '';
            resumeState.linkedin = data.resume.linkedin || '';
            resumeState.github = data.resume.github || '';
            resumeState.target_role = data.resume.target_role || '';
            resumeState.experience_level = data.resume.experience_level || 'Entry';
            resumeState.template = data.resume.template || 'modern';
            resumeState.professional_summary = data.resume.professional_summary || '';
            resumeState.skills = data.resume.skills || [];
            resumeState.education = data.resume.education || [];
            resumeState.work_experiences = data.resume.work_experiences || [];

            // Populate form fields
            populateFormFields();
            renderSkillsList();
            renderEducationList();
            renderWorkExperienceList();
            updatePreview();

            // Close modal
            document.getElementById('resumeListModal').classList.add('hidden');
            showNotification('Resume loaded successfully!');
        } else {
            throw new Error(data.message || 'Failed to load resume');
        }
    } catch (error) {
        console.error('Error loading resume:', error);
        showNotification('Error loading resume. Please try again.', 'error');
    }
}

function populateFormFields() {
    document.getElementById('fullNameInput').value = resumeState.full_name;
    document.getElementById('emailInput').value = resumeState.email;
    document.getElementById('phoneInput').value = resumeState.phone;
    document.getElementById('addressInput').value = resumeState.address;
    document.getElementById('websiteInput').value = resumeState.website;
    document.getElementById('linkedinInput').value = resumeState.linkedin;
    document.getElementById('githubInput').value = resumeState.github;
    document.getElementById('targetRoleInput').value = resumeState.target_role;
    document.getElementById('experienceLevelSelect').value = resumeState.experience_level;
    document.getElementById('templateSelect').value = resumeState.template;
    document.getElementById('professionalSummaryInput').value = resumeState.professional_summary;
}

async function duplicateResume(id) {
    try {
        const response = await fetch('{{ route("ai-resume.duplicate", ["resume" => "__ID__"]) }}'.replace('__ID__', id), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCSRFToken()
            }
        });

        const data = await response.json();
        if (data.success && data.resume) {
            await loadResume(data.resume.id);
            showNotification('Resume duplicated successfully!');
            await loadResumeList(); // Refresh the resume list
        } else {
            throw new Error(data.message || 'Failed to duplicate resume');
        }
    } catch (error) {
        console.error('Error duplicating resume:', error);
        showNotification('Error duplicating resume. Please try again.', 'error');
    }
}

async function deleteResume(id) {
    if (!confirm('Are you sure you want to delete this resume?')) {
        return;
    }

    try {
        const response = await fetch('{{ route("ai-resume.destroy", ["resume" => "__ID__"]) }}'.replace('__ID__', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getCSRFToken()
            }
        });

        const data = await response.json();
        if (data.success) {
            showNotification('Resume deleted successfully!');
            await loadResumeList(); // Refresh the resume list

            // If deleted resume was currently loaded, reset form
            if (resumeState.id == id) {
                resetForm();
            }
        } else {
            throw new Error(data.message || 'Failed to delete resume');
        }
    } catch (error) {
        console.error('Error deleting resume:', error);
        showNotification('Error deleting resume. Please try again.', 'error');
    }
}

function resetForm() {
    // Reset state
    resumeState.id = null;
    resumeState.full_name = '';
    resumeState.email = '';
    resumeState.phone = '';
    resumeState.address = '';
    resumeState.website = '';
    resumeState.linkedin = '';
    resumeState.github = '';
    resumeState.target_role = '';
    resumeState.experience_level = 'Entry';
    resumeState.template = 'modern';
    resumeState.professional_summary = '';
    resumeState.skills = [];
    resumeState.education = [];
    resumeState.work_experiences = [];

    // Clear form fields
    populateFormFields();
    renderSkillsList();
    renderEducationList();
    renderWorkExperienceList();
    updatePreview();
}

// === RESUME LIST MODAL ===
async function showResumeList() {
    document.getElementById('resumeListModal').classList.remove('hidden');
    await loadResumeList();
}

async function loadResumeList() {
    const container = document.getElementById('resumeListContainer');
    container.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin mr-2"></i>Loading resumes...</div>';

    try {
        const response = await fetch('{{ route("ai-resume.index") }}?ajax=1');
        const data = await response.json();

        if (data.success && data.resumes) {
            if (data.resumes.length === 0) {
                container.innerHTML = '<div class="text-center text-gray-500 py-4">No resumes found. Create your first resume!</div>';
            } else {
                container.innerHTML = '';
                data.resumes.forEach(resume => {
                    const div = document.createElement('div');
                    div.className = 'border rounded-lg p-4 hover:bg-gray-50';
                    div.innerHTML = `
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-semibold">${resume.full_name || 'Unnamed Resume'}</h4>
                                <p class="text-sm text-gray-600">${resume.target_role || 'Professional'} • ${resume.experience_level || 'Entry'} Level</p>
                                <p class="text-xs text-gray-500">Updated: ${new Date(resume.updated_at).toLocaleDateString()}</p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="loadResume(${resume.id})" class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="duplicateResume(${resume.id})" class="text-green-600 hover:text-green-800" title="Duplicate">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button onclick="deleteResume(${resume.id})" class="text-red-600 hover:text-red-800" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    container.appendChild(div);
                });
            }
        } else {
            throw new Error('Failed to load resumes');
        }
    } catch (error) {
        console.error('Error loading resumes:', error);
        container.innerHTML = '<div class="text-center text-red-500 py-4">Error loading resumes. Please try again.</div>';
    }
}

// === ATS SCORE MODAL ===
function showATSModal(analysis) {
    const modal = document.getElementById('atsScoreModal');
    const content = document.getElementById('atsScoreContent');

    content.innerHTML = `
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-semibold">ATS Compatibility Score</h4>
                <div class="text-2xl font-bold ${analysis.score >= 7 ? 'text-green-600' : analysis.score >= 4 ? 'text-yellow-600' : 'text-red-600'}">
                    ${analysis.score}/10
                </div>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: ${analysis.score * 10}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-green-50 p-4 rounded-lg">
                <h5 class="font-semibold text-green-800 mb-2">
                    <i class="fas fa-check-circle mr-2"></i>Strengths
                </h5>
                <ul class="text-sm text-green-700 space-y-1">
                    ${analysis.strengths.map(strength => `<li>• ${strength}</li>`).join('')}
                </ul>
            </div>

            <div class="bg-red-50 p-4 rounded-lg">
                <h5 class="font-semibold text-red-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Areas for Improvement
                </h5>
                <ul class="text-sm text-red-700 space-y-1">
                    ${analysis.improvements.map(improvement => `<li>• ${improvement}</li>`).join('')}
                </ul>
            </div>
        </div>

        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <h5 class="font-semibold text-blue-800 mb-2">
                <i class="fas fa-lightbulb mr-2"></i>Overall Feedback
            </h5>
            <p class="text-sm text-blue-700">${analysis.overall_feedback}</p>
        </div>
    `;

    modal.classList.remove('hidden');
}

// === PDF GENERATION ===
async function generatePDF() {
    if (loadingStates.pdf) return;

    if (!resumeState.id) {
        showNotification('Please save your resume first before generating PDF.', 'error');
        return;
    }

    loadingStates.pdf = true;
    showLoading('generatePDFBtn', 'Generating...');

    try {
        const response = await fetch('{{ route("ai-resume.generate-pdf", ["resume" => "__ID__"]) }}'.replace('__ID__', resumeState.id), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCSRFToken()
            }
        });

        const data = await response.json();
        if (data.success && data.pdf_url) {
            window.open(data.pdf_url, '_blank');
            showNotification('PDF generated successfully!');
        } else {
            throw new Error(data.message || 'Failed to generate PDF');
        }
    } catch (error) {
        console.error('Error generating PDF:', error);
        showNotification('Error generating PDF. Please try again.', 'error');
    } finally {
        loadingStates.pdf = false;
        hideLoading('generatePDFBtn', 'Download PDF', 'fas fa-download mr-2');
    }
}

// === THEME TOGGLE ===
function setupThemeToggle() {
    const themeBtn = document.getElementById('themeToggleBtn');
    const body = document.getElementById('mainBody');

    if (themeBtn && body) {
        themeBtn.addEventListener('click', () => {
            body.classList.toggle('dark');
            const isDark = body.classList.contains('dark');
            themeBtn.innerHTML = isDark
                ? '<i class="fas fa-sun mr-2"></i>Light Mode'
                : '<i class="fas fa-moon mr-2"></i>Dark Mode';
        });
    }
}

// === MODAL LOGIC ===
function setupModals() {
    // Resume List Modal
    const showResumeListBtn = document.getElementById('showResumeListBtn');
    const closeResumeListBtn = document.getElementById('closeResumeListModalBtn');
    const resumeListModal = document.getElementById('resumeListModal');

    if (showResumeListBtn) {
        showResumeListBtn.addEventListener('click', showResumeList);
    }

    if (closeResumeListBtn) {
        closeResumeListBtn.addEventListener('click', () => {
            resumeListModal.classList.add('hidden');
        });
    }

    // ATS Score Modal
    const closeAtsBtn = document.getElementById('closeAtsModalBtn');
    const atsModal = document.getElementById('atsScoreModal');

    if (closeAtsBtn) {
        closeAtsBtn.addEventListener('click', () => {
            atsModal.classList.add('hidden');
        });
    }

    // Close modals on backdrop click
    [resumeListModal, atsModal].forEach(modal => {
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    });
}

// === MAIN SETUP FUNCTION ===
function setupEventListeners() {
    // AI Functions
    const generateSummaryBtn = document.getElementById('generateSummaryBtn');
    const generateSkillsBtn = document.getElementById('generateSkillsBtn');
    const analyzeResumeBtn = document.getElementById('analyzeResumeBtn');
    const generatePDFBtn = document.getElementById('generatePDFBtn');
    const saveResumeBtn = document.getElementById('saveResumeBtn');

    if (generateSummaryBtn) {
        generateSummaryBtn.addEventListener('click', generateSummary);
    }

    if (generateSkillsBtn) {
        generateSkillsBtn.addEventListener
