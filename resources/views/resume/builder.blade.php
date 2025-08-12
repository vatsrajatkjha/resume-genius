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
                            <button id="themeToggleBtn"
                                class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-moon mr-2"></i>Dark Mode
                            </button>
                            <button id="showResumeListBtn"
                                class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-list mr-2"></i>My Resumes
                            </button>
                            <button id="generatePDFBtn"
                                class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded-lg transition-colors">
                                <i class="fas fa-download mr-2"></i>Download PDF
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Resume List Modal -->
            <div id="resumeListModal"
                class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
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
            <div id="atsScoreModal"
                class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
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
                                        <input type="text" id="fullNameInput"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                            <input type="email" id="emailInput"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                            <input type="tel" id="phoneInput"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                        <textarea id="addressInput" rows="2"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                            <input type="url" id="websiteInput"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                                            <input type="url" id="linkedinInput"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">GitHub</label>
                                            <input type="url" id="githubInput"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                                        <input type="text" id="targetRoleInput"
                                            placeholder="e.g., Software Engineer, Marketing Manager"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Experience
                                            Level</label>
                                        <select id="experienceLevelSelect"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="Entry">Entry Level</option>
                                            <option value="Mid">Mid Level</option>
                                            <option value="Senior">Senior Level</option>
                                            <option value="Executive">Executive Level</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Template
                                            Style</label>
                                        <select id="templateSelect"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                                <textarea id="professionalSummaryInput" rows="4"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    placeholder="Your AI-generated summary will appear here..."></textarea>
                                <div class="flex justify-end mt-2">
                                    <button id="generateSummaryBtn"
                                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-semibold">
                                        <i class="fas fa-magic mr-2"></i><span class="btn-text">Generate with
                                            AI</span>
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
                                        <input type="text" id="newSkillInput" placeholder="Add a skill"
                                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <button id="addSkillBtn"
                                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button id="generateSkillsBtn"
                                            class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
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
                                    <button id="addEducationBtn"
                                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
                                        <i class="fas fa-plus mr-2"></i>Add Education
                                    </button>
                                </div>
                            </div>

                            <!-- Save/Update Buttons -->
                            <div class="bg-white rounded-lg shadow-md p-6">
                                <div class="flex space-x-3">
                                    <button id="saveResumeBtn"
                                        class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">
                                        <i class="fas fa-save mr-2"></i><span class="btn-text">Save Resume</span>
                                    </button>
                                    <button id="analyzeResumeBtn"
                                        class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 font-semibold">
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
                                <button id="addWorkExperienceBtn"
                                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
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
                    if (textSpan) textSpan.textContent = text;
                    const icon = btn.querySelector('i');
                    if (icon) icon.className = 'fas fa-spinner fa-spin mr-2';
                }
            }

            function hideLoading(buttonId, text, iconClass = 'fas fa-magic mr-2') {
                const btn = document.getElementById(buttonId);
                if (btn) {
                    btn.disabled = false;
                    const textSpan = btn.querySelector('.btn-text');
                    if (textSpan) textSpan.textContent = text;
                    const icon = btn.querySelector('i');
                    if (icon) icon.className = iconClass;
                }
            }

            function showNotification(message, type = 'success') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        } text-white max-w-md`;
                notification.innerHTML = `
            <div class="flex items-start">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} mr-2 mt-0.5"></i>
                <span>${message}</span>
            </div>
        `;
                document.body.appendChild(notification);
                setTimeout(() => notification.remove(), 3000);
            }

            function getCSRFToken() {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (!token) console.error('CSRF token not found');
                return token;
            }

            // === SAFE FETCH UTILITY ===
            async function safeFetch(url, options) {
                try {
                    const response = await fetch(url, options);
                    if (!response.ok) {
                        const contentType = response.headers.get('content-type');
                        if (contentType && contentType.includes('application/json')) {
                            const errorData = await response.json().catch(() => ({}));
                            throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
                        } else {
                            const text = await response.text();
                            throw new Error(`Non-JSON response received: ${text.substring(0, 100)}...`);
                        }
                    }
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        const text = await response.text();
                        throw new Error(`Expected JSON, received: ${text.substring(0, 100)}...`);
                    }
                    return await response.json();
                } catch (error) {
                    console.error(`safeFetch error for ${url}:`, error);
                    throw error;
                }
            }

            // === PREVIEW UPDATE FUNCTION ===
            function updatePreview() {
                document.getElementById('previewFullName').textContent = resumeState.full_name || 'Your Name';
                document.getElementById('previewEmail').textContent = resumeState.email || 'your.email@example.com';
                document.getElementById('previewPhone').textContent = resumeState.phone || 'Your Phone';
                document.getElementById('previewAddress').textContent = resumeState.address || '';

                const websiteEl = document.getElementById('previewWebsite');
                const linkedinEl = document.getElementById('previewLinkedin');
                const githubEl = document.getElementById('previewGithub');
                websiteEl.innerHTML = resumeState.website ?
                    `<a href="${resumeState.website}" class="text-blue-600">${resumeState.website}</a>` : '';
                linkedinEl.innerHTML = resumeState.linkedin ?
                    `<a href="${resumeState.linkedin}" class="text-blue-600">LinkedIn</a>` : '';
                githubEl.innerHTML = resumeState.github ? `<a href="${resumeState.github}" class="text-blue-600">GitHub</a>` :
                    '';

                document.getElementById('previewSummary').textContent = resumeState.professional_summary || '';

                const skillsList = document.getElementById('previewSkills');
                skillsList.innerHTML = '';
                resumeState.skills.forEach(skill => {
                    const span = document.createElement('span');
                    span.className = 'bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm';
                    span.textContent = skill;
                    skillsList.appendChild(span);
                });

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

            // === FORM FIELD SYNC ===
            function syncFormFields() {
                document.getElementById('fullNameInput').value = resumeState.full_name || '';
                document.getElementById('emailInput').value = resumeState.email || '';
                document.getElementById('phoneInput').value = resumeState.phone || '';
                document.getElementById('addressInput').value = resumeState.address || '';
                document.getElementById('websiteInput').value = resumeState.website || '';
                document.getElementById('linkedinInput').value = resumeState.linkedin || '';
                document.getElementById('githubInput').value = resumeState.github || '';
                document.getElementById('targetRoleInput').value = resumeState.target_role || '';
                document.getElementById('experienceLevelSelect').value = resumeState.experience_level || 'Entry';
                document.getElementById('templateSelect').value = resumeState.template || 'modern';
                document.getElementById('professionalSummaryInput').value = resumeState.professional_summary || '';
                updatePreview();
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
                        <input type="text" id="eduDegree-${index}" value="${edu.degree}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Institution *</label>
                        <input type="text" id="eduInstitution-${index}" value="${edu.institution}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field of Study</label>
                        <input type="text" id="eduField-${index}" value="${edu.field_of_study}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">GPA</label>
                        <input type="text" id="eduGPA-${index}" value="${edu.gpa}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" id="eduStart-${index}" value="${edu.start_date}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" id="eduEnd-${index}" value="${edu.end_date}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Achievements (comma separated)</label>
                    <input type="text" id="eduAchievements-${index}" value="${edu.achievements}" placeholder="e.g. Dean's List, Scholarship" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            `;
                    educationList.appendChild(div);

                    // Add event listeners for input fields
                    ['degree', 'institution', 'field_of_study', 'gpa', 'start_date', 'end_date', 'achievements'].forEach
                        (field => {
                            const input = document.getElementById(
                                `edu${field.charAt(0).toUpperCase() + field.slice(1)}-${index}`);
                            if (input) {
                                input.addEventListener('input', (e) => {
                                    updateEducationField(index, field, e.target.value);
                                    console.log(`Updated education field ${field} for index ${index}:`, e
                                        .target.value); // Debug log
                                });
                            } else {
                                console.error(
                                    `Education input edu${field.charAt(0).toUpperCase() + field.slice(1)}-${index} not found`
                                );
                            }
                        });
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
                    budget_managed: ''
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
                        <input type="text" id="workExpTitle-${index}" value="${exp.job_title}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company *</label>
                        <input type="text" id="workExpCompany-${index}" value="${exp.company}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" id="workExpLocation-${index}" value="${exp.location}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                        <input type="date" id="workExpStart-${index}" value="${exp.start_date}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" id="workExpEnd-${index}" value="${exp.end_date}" ${exp.is_current ? 'disabled' : ''} class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="workExpCurrent-${index}" ${exp.is_current ? 'checked' : ''} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Currently working here</span>
                    </label>
                </div>
                     <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
            <textarea rows="4"
                id="workExpDesc-${index}"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">${exp.description}</textarea>
            <div class="flex justify-end mt-2">
                <button onclick="improveDescription(${index})"
                    id="improveBtn-${index}"
                    class="bg-gray-600 text-white px-3 py-1 rounded-md hover:bg-gray-700 text-xs font-semibold">
                    <i class="fas fa-magic mr-1"></i><span class="btn-text">Improve with AI</span>
                </button>
            </div>
        </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Team Size</label>
                        <input type="number" id="workExpTeamSize-${index}" value="${exp.team_size}" min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Budget Managed ($)</label>
                        <input type="number" id="workExpBudget-${index}" value="${exp.budget_managed}" min="0" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            `;
                    workExpList.appendChild(div);

                    // Add event listeners for input fields
                    ['job_title', 'company', 'location', 'start_date', 'end_date', 'team_size', 'budget_managed']
                    .forEach(field => {
                        const input = document.getElementById(
                            `workExp${field.charAt(0).toUpperCase() + field.slice(1).replace('_', '')}-${index}`
                        );
                        if (input) {
                            input.addEventListener('input', (e) => updateWorkExperienceField(index, field, e
                                .target.value));
                        }
                    });
                    document.getElementById(`workExpCurrent-${index}`).addEventListener('change', (e) => {
                        updateWorkExperienceField(index, 'is_current', e.target.checked);
                    });
                    document.getElementById(`workExpDesc-${index}`).addEventListener('input', (e) => {
                        updateWorkExperienceField(index, 'description', e.target.value);
                    });
                });
            }

            function updateWorkExperienceField(index, field, value) {
                if (resumeState.work_experiences[index]) {
                    resumeState.work_experiences[index][field] = value;
                    updatePreview();
                    if (field === 'is_current' && value === true) {
                        resumeState.work_experiences[index].end_date = '';
                        renderWorkExperienceList();
                    }
                }
            }

            // === AI FUNCTIONS ===
            async function generateSummary() {
                const experiences = resumeState.work_experiences.map(exp => exp.description).filter(desc => desc.trim());
                if (experiences.length === 0) {
                    showNotification('Please add at least one work experience description.', 'error');
                    return;
                }

                showLoading('generateSummaryBtn', 'Generating...');
                try {
                    const data = await safeFetch('{{ route('ai.summary') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCSRFToken()
                        },
                        body: JSON.stringify({
                            experiences,
                            target_role: resumeState.target_role,
                            experience_level: resumeState.experience_level
                        })
                    });

                    console.log('generateSummary response:', data); // Debug log

                    if (typeof data.summary === 'string') {
                        resumeState.professional_summary = data.summary;
                        const summaryInput = document.getElementById('professionalSummaryInput');
                        if (summaryInput) {
                            summaryInput.value = data.summary;
                        } else {
                            console.error('professionalSummaryInput not found');
                        }
                        updatePreview();
                        showNotification('Summary generated successfully!');
                    } else {
                        throw new Error(data.message || 'Failed to generate summary: Invalid response format');
                    }
                } catch (error) {
                    console.error('generateSummary error:', error);
                    showNotification(error.message || 'Error generating summary. Please try again.', 'error');
                } finally {
                    hideLoading('generateSummaryBtn', 'Generate with AI');
                }
            }

            async function generateSkills() {
                const experiences = resumeState.work_experiences.map(exp => exp.description).filter(desc => desc.trim());
                if (experiences.length === 0) {
                    showNotification('Please add at least one work experience description.', 'error');
                    return;
                }

                showLoading('generateSkillsBtn', 'Generating...');
                try {
                    const data = await safeFetch('{{ route('ai.skills') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCSRFToken()
                        },
                        body: JSON.stringify({
                            experiences,
                            target_role: resumeState.target_role,
                            experience_level: resumeState.experience_level
                        })
                    });

                    console.log('generateSkills response:', data); // Debug log

                    if (Array.isArray(data.skills)) {
                        // Extract skill names from objects
                        const newSkills = data.skills.map(skill =>
                            typeof skill === 'string' ? skill : skill.skill || skill.name || skill.text
                        ).filter(Boolean);

                        resumeState.skills = [...new Set([...resumeState.skills, ...newSkills])];

                        console.log('Updated skills:', resumeState.skills); // Debug log
                        renderSkillsList();
                        updatePreview();
                        showNotification('Skills generated successfully!');
                    } else {
                        throw new Error(data.message || 'Failed to generate skills: Invalid response format');
                    }
                } catch (error) {
                    console.error('generateSkills error:', error);
                    showNotification(error.message || 'Error generating skills. Please try again.', 'error');
                } finally {
                    hideLoading('generateSkillsBtn', 'AI');
                }
            }





            async function improveDescription(index) {
                // Get current input values directly from DOM
                const jobTitleInput = document.getElementById(`workExpTitle-${index}`);
                const descriptionInput = document.getElementById(`workExpDesc-${index}`);

                const jobTitle = jobTitleInput ? jobTitleInput.value.trim() : '';
                const description = descriptionInput ? descriptionInput.value.trim() : '';

                console.log('Improve Description Input:', {
                    jobTitle,
                    description
                }); // Debug

                if (!jobTitle || !description) {
                    showNotification('Please provide both job title and description.', 'error');
                    return;
                }

                const buttonId = `improveBtn-${index}`;
                showLoading(buttonId, 'Improving...');

                try {
                    const data = await safeFetch('{{ route('ai.description') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCSRFToken()
                        },
                        body: JSON.stringify({
                            job_title: jobTitle,
                            description: description,
                            target_role: resumeState.target_role,
                            company: resumeState.work_experiences[index].company || ''
                        })
                    });

                    if (typeof data.description === 'string') {
                        // Update state AND input field
                        resumeState.work_experiences[index].description = data.description;
                        if (descriptionInput) descriptionInput.value = data.description;

                        updatePreview();
                        showNotification('Description improved successfully!');
                    } else {
                        throw new Error('Invalid response format');
                    }
                } catch (error) {
                    console.error('Description improvement error:', error);
                    showNotification(error.message || 'Error improving description. Please try again.', 'error');
                } finally {
                    hideLoading(buttonId, 'Improve with AI');
                }
            }


            async function analyzeResume() {
                if (!resumeState.full_name || !resumeState.email) {
                    showNotification('Please fill in at least your name and email.', 'error');
                    return;
                }

                showLoading('analyzeResumeBtn', 'Analyzing...');
                try {
                    const data = await safeFetch('{{ route('ai.analyze') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCSRFToken()
                        },
                        body: JSON.stringify({
                            resume_data: resumeState
                        })
                    });

                    console.log('analyzeResume response:', data); // Debug log

                    if (data.analysis && typeof data.analysis.score === 'number' && Array.isArray(data.analysis
                            .strengths) && Array.isArray(data.analysis.improvements)) {
                        showATSScoreModal(data.analysis);
                        showNotification('Resume analyzed successfully!');
                    } else {
                        throw new Error(data.message || 'Failed to analyze resume: Invalid response format');
                    }
                } catch (error) {
                    console.error('analyzeResume error:', error);
                    showNotification(error.message || 'Error analyzing resume. Please try again.', 'error');
                } finally {
                    hideLoading('analyzeResumeBtn', 'Analyze', 'fas fa-chart-line mr-2');
                }
            }


            function showATSScoreModal(analysis) {
                const modal = document.getElementById('atsScoreModal');
                const content = document.getElementById('atsScoreContent');
                if (!modal || !content) {
                    console.error('ATS modal or content element not found');
                    return;
                }

                content.innerHTML = `
            <div class="text-center mb-6">
                <div class="text-4xl font-bold text-blue-600">${analysis.score}/10</div>
                <div class="text-lg text-gray-600">ATS Score</div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-green-600 mb-3">Strengths</h4>
                    <ul class="space-y-2">
                        ${analysis.strengths?.length ? analysis.strengths.map(strength => `<li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i>${strength}</li>`).join('') : '<li>No strengths provided</li>'}
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-orange-600 mb-3">Areas for Improvement</h4>
                    <ul class="space-y-2">
                        ${analysis.improvements?.length ? analysis.improvements.map(improvement => `<li class="flex items-start"><i class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-2"></i>${improvement}</li>`).join('') : '<li>No improvements provided</li>'}
                    </ul>
                </div>
            </div>
            <div class="mt-6">
                <h4 class="font-semibold text-gray-800 mb-3">Overall Feedback</h4>
                <p class="text-gray-700">${analysis.overall_feedback || 'No feedback provided'}</p>
            </div>
        `;
                console.log('ATS modal content:', content.innerHTML); // Debug log
                modal.classList.remove('hidden');
            }


            // === SAVE/LOAD FUNCTIONS ===
            async function saveResume() {
                if (!resumeState.full_name || !resumeState.email) {
                    showNotification('Please fill in at least your name and email.', 'error');
                    return;
                }

                const updateUrlTemplate = '{{ route('ai-resume.update', ['resume' => '__ID__']) }}';
                const url = resumeState.id ? updateUrlTemplate.replace('__ID__', resumeState.id) :
                    '{{ route('ai-resume.store') }}';
                const method = resumeState.id ? 'PUT' : 'POST';

                showLoading('saveResumeBtn', 'Saving...');
                try {
                    const data = await safeFetch(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCSRFToken()
                        },
                        body: JSON.stringify(resumeState)
                    });

                    if (data.success) {
                        if (!resumeState.id) resumeState.id = data.resume.id;
                        showNotification('Resume saved successfully!');
                        loadResumesList();
                    } else {
                        throw new Error(data.message || 'Failed to save resume');
                    }
                } catch (error) {
                    showNotification(error.message || 'Error saving resume. Please try again.', 'error');
                } finally {
                    hideLoading('saveResumeBtn', 'Save Resume', 'fas fa-save mr-2');
                }
            }

            async function loadResume(id) {
                const showUrlTemplate = '{{ route('ai-resume.show', ['resume' => '__ID__']) }}';
                const showUrl = showUrlTemplate.replace('__ID__', id);

                try {
                    const data = await safeFetch(showUrl, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (data.success) {
                        Object.assign(resumeState, data.resume);
                        resumeState.skills = resumeState.skills || [];
                        resumeState.education = resumeState.education || [];
                        resumeState.work_experiences = resumeState.work_experiences || [];
                        syncFormFields();
                        renderSkillsList();
                        renderEducationList();
                        renderWorkExperienceList();
                        updatePreview();
                        document.getElementById('resumeListModal')?.classList.add('hidden');
                        showNotification('Resume loaded successfully!');
                    } else {
                        throw new Error(data.message || 'Failed to load resume');
                    }
                } catch (error) {
                    showNotification(error.message || 'Error loading resume. Please try again.', 'error');
                }
            }

            async function duplicateResume(id) {
                const duplicateUrlTemplate = '{{ route('ai-resume.duplicate', ['resume' => '__ID__']) }}';
                const duplicateUrl = duplicateUrlTemplate.replace('__ID__', id);

                try {
                    const data = await safeFetch(duplicateUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getCSRFToken()
                        }
                    });
                    if (data.success) {
                        await loadResume(data.resume.id);
                        showNotification('Resume duplicated successfully!');
                        loadResumesList();
                    } else {
                        throw new Error(data.message || 'Failed to duplicate resume');
                    }
                } catch (error) {
                    showNotification(error.message || 'Error duplicating resume. Please try again.', 'error');
                }
            }

            async function deleteResume(id) {
                if (!confirm('Are you sure you want to delete this resume?')) return;

                const deleteUrlTemplate = '{{ route('ai-resume.destroy', ['resume' => '__ID__']) }}';
                const deleteUrl = deleteUrlTemplate.replace('__ID__', id);

                try {
                    const data = await safeFetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': getCSRFToken()
                        }
                    });
                    if (data.success) {
                        showNotification('Resume deleted successfully!');
                        loadResumesList();
                        if (resumeState.id == id) resetResumeForm();
                    } else {
                        throw new Error(data.message || 'Failed to delete resume');
                    }
                } catch (error) {
                    showNotification(error.message || 'Error deleting resume. Please try again.', 'error');
                }
            }

            function resetResumeForm() {
                Object.assign(resumeState, {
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
                });
                syncFormFields();
                renderSkillsList();
                renderEducationList();
                renderWorkExperienceList();
                updatePreview();
            }

            // === RESUME LIST MANAGEMENT ===
            async function loadResumesList() {
                try {
                    const data = await safeFetch('/api/ai-resume', { // Updated to API endpoint
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    console.log('loadResumesList response:', data);
                    if (data.success && Array.isArray(data.resumes)) {
                        renderResumesList(data.resumes);
                    } else {
                        throw new Error(data.message || 'Failed to load resumes: Invalid response format');
                    }
                } catch (error) {
                    console.error('loadResumesList error:', error);
                    showNotification('Error loading resumes. Please try again.', 'error');
                    renderResumesListFromPage();
                }
            }

            function renderResumesList(resumes) {
                const container = document.getElementById('resumeListContainer');
                if (!container) return;

                if (!resumes || resumes.length === 0) {
                    container.innerHTML =
                        '<div class="text-center text-gray-500 py-8">No resumes found. Create your first resume!</div>';
                    return;
                }

                container.innerHTML = resumes.map(resume => `
            <div class="border rounded-lg p-4 hover:bg-gray-50">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold">${resume.full_name || 'Unnamed Resume'}</h4>
                        <p class="text-sm text-gray-600">${resume.target_role || 'Professional'} • ${resume.experience_level || 'Entry Level'}</p>
                        <p class="text-xs text-gray-400">${new Date(resume.updated_at).toLocaleDateString()}</p>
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
            </div>
        `).join('');
            }

            function renderResumesListFromPage() {
                const container = document.getElementById('resumeListContainer');
                if (!container) return;
                container.innerHTML =
                    '<div class="text-center text-gray-500 py-8">Unable to load resumes. Please refresh the page.</div>';
            }

            // === PDF GENERATION ===
            // async function generatePDF() {
            //     if (!resumeState.id) {
            //         showNotification('Please save your resume first before generating PDF.', 'error');
            //         return;
            //     }

            //     const pdfUrlTemplate = '{{ route('ai-resume.generate-pdf', ['resume' => '__ID__']) }}';
            //     const pdfUrl = pdfUrlTemplate.replace('__ID__', resumeState.id);

            //     showLoading('generatePDFBtn', 'Generating...');
            //     try {
            //         const data = await safeFetch(pdfUrl, {
            //             method: 'POST',
            //             headers: { 'X-CSRF-TOKEN': getCSRFToken() }
            //         });
            //         if (data.success && data.pdf_url) {
            //             const absoluteUrl = new URL(data.pdf_url, window.location.origin).href;
            //             const link = document.createElement('a');
            //             link.href = absoluteUrl;
            //             link.target = '_blank';
            //             link.rel = 'noopener noreferrer';
            //             document.body.appendChild(link);
            //             link.click();
            //             document.body.removeChild(link);
            //             showNotification('PDF generated successfully!');
            //         } else {
            //             throw new Error(data.message || 'Failed to generate PDF');
            //         }
            //     } catch (error) {
            //         showNotification(error.message || 'Error generating PDF. Please try again.', 'error');
            //     } finally {
            //         hideLoading('generatePDFBtn', 'Download PDF', 'fas fa-download mr-2');
            //     }
            // }


            async function generatePDF() {
                if (!resumeState.id) {
                    showNotification('Please save your resume first before generating PDF.', 'error');
                    return;
                }

                const pdfUrlTemplate = '{{ route('ai-resume.generate-pdf', ['resume' => '__ID__']) }}';
                const pdfUrl = pdfUrlTemplate.replace('__ID__', resumeState.id);

                showLoading('generatePDFBtn', 'Generating...');
                try {
                    const data = await safeFetch(pdfUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getCSRFToken()
                        }
                    });
                    if (data.success && data.pdf_url) {
                        const absoluteUrl = new URL(data.pdf_url, window.location.origin).href;
                        window.open(absoluteUrl, '_blank'); // Open in new tab to handle potential redirects
                        showNotification('PDF generated successfully!');
                    } else {
                        throw new Error(data.message || 'Failed to generate PDF');
                    }
                } catch (error) {
                    console.error('generatePDF error:', error);
                    showNotification(error.message || 'Error generating PDF. Please try again.', 'error');
                } finally {
                    hideLoading('generatePDFBtn', 'Download PDF', 'fas fa-download mr-2');
                }
            }

            // === THEME TOGGLE ===
            function setupThemeToggle() {
                const themeToggleBtn = document.getElementById('themeToggleBtn');
                const body = document.getElementById('mainBody');
                if (!themeToggleBtn || !body) return;

                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const savedTheme = localStorage.getItem('theme') || (prefersDark ? 'dark' : 'light');
                applyTheme(savedTheme);

                themeToggleBtn.addEventListener('click', () => {
                    const currentTheme = body.classList.contains('dark') ? 'dark' : 'light';
                    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                    applyTheme(newTheme);
                    localStorage.setItem('theme', newTheme);
                });
            }

            function applyTheme(theme) {
                const body = document.getElementById('mainBody');
                const themeToggleBtn = document.getElementById('themeToggleBtn');
                if (!body || !themeToggleBtn) return;

                if (theme === 'dark') {
                    body.classList.add('dark', 'bg-gray-900', 'text-white');
                    body.classList.remove('bg-gray-50', 'text-gray-800');
                    themeToggleBtn.innerHTML = '<i class="fas fa-sun mr-2"></i>Light Mode';
                } else {
                    body.classList.remove('dark', 'bg-gray-900', 'text-white');
                    body.classList.add('bg-gray-50', 'text-gray-800');
                    themeToggleBtn.innerHTML = '<i class="fas fa-moon mr-2"></i>Dark Mode';
                }
            }

            // === MODAL MANAGEMENT ===
            function setupModals() {
                const showResumeListBtn = document.getElementById('showResumeListBtn');
                const closeResumeListBtn = document.getElementById('closeResumeListModalBtn');
                const resumeListModal = document.getElementById('resumeListModal');
                const closeAtsBtn = document.getElementById('closeAtsModalBtn');
                const atsModal = document.getElementById('atsScoreModal');

                if (showResumeListBtn && resumeListModal) {
                    showResumeListBtn.addEventListener('click', () => {
                        loadResumesList();
                        resumeListModal.classList.remove('hidden');
                    });
                }

                if (closeResumeListBtn && resumeListModal) {
                    closeResumeListBtn.addEventListener('click', () => {
                        resumeListModal.classList.add('hidden');
                    });
                }

                if (closeAtsBtn && atsModal) {
                    closeAtsBtn.addEventListener('click', () => {
                        atsModal.classList.add('hidden');
                    });
                }

                [resumeListModal, atsModal].forEach(modal => {
                    if (modal) {
                        modal.addEventListener('click', (e) => {
                            if (e.target === modal) modal.classList.add('hidden');
                        });
                    }
                });
            }

            // === MAIN INITIALIZATION ===
            document.addEventListener('DOMContentLoaded', function() {
                syncFormFields();
                setupFormListeners();
                setupSkillsLogic();
                setupEducationLogic();
                setupWorkExperienceLogic();
                setupModals();
                setupThemeToggle();

                document.getElementById('generateSummaryBtn')?.addEventListener('click', generateSummary);
                document.getElementById('saveResumeBtn')?.addEventListener('click', saveResume);
                document.getElementById('analyzeResumeBtn')?.addEventListener('click', analyzeResume);
                document.getElementById('generatePDFBtn')?.addEventListener('click', generatePDF);

                updatePreview();
                loadResumesList();

                console.log('Resume Builder initialized successfully');
            });

            // Global functions for onclick handlers
            window.removeSkill = removeSkill;
            window.removeEducation = removeEducation;
            window.updateEducationField = updateEducationField;
            window.removeWorkExperience = removeWorkExperience;
            window.updateWorkExperienceField = updateWorkExperienceField;
            window.improveDescription = improveDescription;
            window.loadResume = loadResume;
            window.duplicateResume = duplicateResume;
            window.deleteResume = deleteResume;
        </script>
    </body>

    </html>
