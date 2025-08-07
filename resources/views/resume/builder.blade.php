<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Professional Resume Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50 text-gray-800" x-data="resumeBuilder()">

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
                    <button @click="showResumeList = !showResumeList" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-list mr-2"></i>My Resumes
                    </button>
                    <button @click="generatePDF()" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-download mr-2"></i>Download PDF
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Resume List Modal -->
    <div x-show="showResumeList" x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">My Resumes</h3>
                <button @click="showResumeList = false" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @foreach($resumes as $resume)
                <div class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="font-semibold">{{ $resume->full_name }}</h4>
                            <p class="text-sm text-gray-600">{{ $resume->target_role ?? 'Professional' }} • {{ $resume->formatted_experience_level }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <button @click="loadResume({{ $resume->id }})" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button @click="duplicateResume({{ $resume->id }})" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button @click="deleteResume({{ $resume->id }})" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
            </button>
                        </div>
                    </div>
                </div>
                @endforeach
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
                                <input type="text" x-model="resume.full_name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                    <input type="email" x-model="resume.email" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="tel" x-model="resume.phone" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <textarea x-model="resume.address" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                    <input type="url" x-model="resume.website" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                                    <input type="url" x-model="resume.linkedin" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">GitHub</label>
                                    <input type="url" x-model="resume.github" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                                <input type="text" x-model="resume.target_role" placeholder="e.g., Software Engineer, Marketing Manager" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Experience Level</label>
                                <select x-model="resume.experience_level" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="Entry">Entry Level</option>
                                    <option value="Mid">Mid Level</option>
                                    <option value="Senior">Senior Level</option>
                                    <option value="Executive">Executive Level</option>
                                </select>
                    </div>
                    <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Style</label>
                                <select x-model="resume.template" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                        <textarea x-model="resume.professional_summary" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Your AI-generated summary will appear here..."></textarea>
                        <div class="flex justify-end mt-2">
                            <button @click="generateSummary()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-semibold">
                                <i class="fas fa-magic mr-2"></i>Generate with AI
                            </button>
                        </div>
                        <div x-show="summaryLoading" class="mt-2 text-sm text-gray-500">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Generating...
                        </div>
                    </div>

                    <!-- Skills -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            <i class="fas fa-tools mr-2 text-blue-600"></i>Skills
                        </h2>
                        <div class="space-y-3">
                            <div x-show="resume.skills.length > 0" class="flex flex-wrap gap-2">
                                <template x-for="(skill, index) in resume.skills" :key="index">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center">
                                        <span x-text="skill.name || skill"></span>
                                        <button @click="removeSkill(index)" class="ml-2 text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>
                                    </span>
                                </template>
                            </div>
                            <div class="flex space-x-2">
                                <input type="text" x-model="newSkill" @keyup.enter="addSkill()" placeholder="Add a skill" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <button @click="addSkill()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button @click="generateSkills()" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                                    <i class="fas fa-magic"></i>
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
                            <template x-for="(edu, index) in resume.education" :key="index">
                                <div class="border rounded-lg p-4 bg-gray-50">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-semibold text-lg">Education #<span x-text="index + 1"></span></h3>
                                        <button @click="removeEducation(index)" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Degree *</label>
                                            <input type="text" x-model="edu.degree" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Institution *</label>
                                            <input type="text" x-model="edu.institution" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Field of Study</label>
                                            <input type="text" x-model="edu.field_of_study" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">GPA</label>
                                            <input type="text" x-model="edu.gpa" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                                            <input type="date" x-model="edu.start_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                                            <input type="date" x-model="edu.end_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Achievements (comma separated)</label>
                                        <input type="text" x-model="edu.achievements" placeholder="e.g. Dean's List, Scholarship" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            </template>
                            <button @click="addEducation()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
                                <i class="fas fa-plus mr-2"></i>Add Education
                            </button>
                        </div>
                    </div>

                    <!-- Save/Update Buttons -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex space-x-3">
                            <button @click="saveResume()" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">
                                <i class="fas fa-save mr-2"></i>Save Resume
                            </button>
                            <button @click="analyzeResume()" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 font-semibold">
                                <i class="fas fa-chart-line mr-2"></i>Analyze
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
                        <button @click="addWorkExperience()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold">
                            <i class="fas fa-plus mr-2"></i>Add Experience
                        </button>
                    </div>
                    
                    <div class="space-y-6">
                        <template x-for="(experience, index) in resume.work_experiences" :key="index">
                            <div class="border rounded-lg p-4 bg-gray-50">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="font-semibold text-lg">Work Experience #<span x-text="index + 1"></span></h3>
                                    <button @click="removeWorkExperience(index)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Job Title *</label>
                                        <input type="text" x-model="experience.job_title" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Company *</label>
                                        <input type="text" x-model="experience.company" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                                        <input type="text" x-model="experience.location" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                                        <input type="date" x-model="experience.start_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                                        <input type="date" x-model="experience.end_date" :disabled="experience.is_current" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" x-model="experience.is_current" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Currently working here</span>
                                    </label>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                                    <textarea x-model="experience.description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    <div class="flex justify-end mt-2">
                                        <button @click="improveDescription(index)" class="bg-gray-600 text-white px-3 py-1 rounded-md hover:bg-gray-700 text-xs font-semibold">
                                            <i class="fas fa-magic mr-1"></i>Improve with AI
                                        </button>
                                    </div>
                                    <div x-show="experience.improving" class="mt-2 text-sm text-gray-500">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Improving...
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Team Size</label>
                                        <input type="number" x-model="experience.team_size" min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Budget Managed ($)</label>
                                        <input type="number" x-model="experience.budget_managed" min="0" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Resume Preview -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">
                        <i class="fas fa-eye mr-2 text-blue-600"></i>Resume Preview
                    </h2>
                    <div class="border rounded-lg p-6 bg-gray-50 min-h-[600px]">
                        <div class="text-center mb-6">
                            <h1 class="text-2xl font-bold text-gray-800" x-text="resume.full_name || 'Your Name'"></h1>
                            <div class="text-gray-600 mt-2" x-text="resume.email || 'your.email@example.com'"></div>
                            <div class="text-gray-600" x-text="resume.phone || 'Your Phone'"></div>
                        </div>
                        
                        <div x-show="resume.professional_summary" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-2">Professional Summary</h2>
                            <p class="text-gray-700" x-text="resume.professional_summary"></p>
                        </div>
                        
                        <div x-show="resume.work_experiences.length > 0" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Work Experience</h2>
                            <div class="space-y-4">
                                <template x-for="(experience, index) in resume.work_experiences" :key="index">
                                    <div class="border-l-4 border-blue-500 pl-4">
                                        <div class="font-semibold text-gray-800" x-text="experience.job_title"></div>
                                        <div class="text-gray-600" x-text="experience.company + (experience.location ? ' - ' + experience.location : '')"></div>
                                        <div class="text-sm text-gray-500" x-text="experience.start_date + ' - ' + (experience.is_current ? 'Present' : experience.end_date)"></div>
                                        <div class="mt-2 text-gray-700" x-text="experience.description"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <div x-show="resume.skills.length > 0" class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Skills</h2>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="(skill, index) in resume.skills" :key="index">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm" x-text="skill.name || skill"></span>
                                </template>
                            </div>
                        </div>

                        <div x-show="resume.education.length > 0" class="mt-6">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Education</h2>
                            <div class="space-y-4">
                                <template x-for="(edu, index) in resume.education" :key="index">
                                    <div class="border-l-4 border-blue-500 pl-4">
                                        <div class="font-semibold text-gray-800" x-text="edu.degree + (edu.field_of_study ? ' in ' + edu.field_of_study : '')"></div>
                                        <div class="text-gray-600" x-text="edu.institution"></div>
                                        <div class="text-sm text-gray-500" x-text="(edu.start_date || '') + (edu.end_date ? ' - ' + edu.end_date : '')"></div>
                                        <div class="text-gray-700" x-text="edu.gpa ? 'GPA: ' + edu.gpa : ''"></div>
                                        <div class="text-gray-700" x-text="edu.achievements"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function resumeBuilder() {
    return {
        showResumeList: false,
        summaryLoading: false,
        newSkill: '',
        resume: {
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
        },

        addWorkExperience() {
            this.resume.work_experiences.push({
                job_title: '',
                company: '',
                location: '',
                start_date: '',
                end_date: '',
                is_current: false,
                description: '',
                team_size: null,
                budget_managed: null,
                improving: false
            });
        },

        removeWorkExperience(index) {
            this.resume.work_experiences.splice(index, 1);
        },

        addSkill() {
            if (this.newSkill.trim()) {
                this.resume.skills.push(this.newSkill.trim());
                this.newSkill = '';
            }
        },

        removeSkill(index) {
            this.resume.skills.splice(index, 1);
        },

        addEducation() {
            this.resume.education.push({
                degree: '',
                institution: '',
                field_of_study: '',
                start_date: '',
                end_date: '',
                gpa: '',
                achievements: ''
            });
        },

        removeEducation(index) {
            this.resume.education.splice(index, 1);
        },

        async generateSummary() {
            const experiences = this.resume.work_experiences
                .map(exp => exp.description)
                .filter(desc => desc.trim());

            if (experiences.length === 0) {
            alert('Please add at least one work experience description.');
            return;
        }

            this.summaryLoading = true;
        try {
            const response = await fetch('{{ route("ai.summary") }}', {
                method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        experiences: experiences,
                        target_role: this.resume.target_role,
                        experience_level: this.resume.experience_level
                    })
            });
            const data = await response.json();
                this.resume.professional_summary = data.summary;
        } catch (error) {
                alert('Error generating summary. Please try again.');
            console.error(error);
        } finally {
                this.summaryLoading = false;
            }
        },

        async improveDescription(index) {
            const experience = this.resume.work_experiences[index];
            
            if (!experience.job_title || !experience.description) {
                alert('Please provide both job title and description.');
            return;
        }

            experience.improving = true;
        try {
            const response = await fetch('{{ route("ai.description") }}', {
                method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        job_title: experience.job_title,
                        description: experience.description,
                        target_role: this.resume.target_role,
                        company: experience.company
                    })
            });
            const data = await response.json();
                experience.description = data.description;
        } catch (error) {
                alert('Error improving description. Please try again.');
            console.error(error);
        } finally {
                experience.improving = false;
            }
        },

        async generateSkills() {
            const experiences = this.resume.work_experiences
                .map(exp => exp.description)
                .filter(desc => desc.trim());

            if (experiences.length === 0) {
                alert('Please add at least one work experience description.');
                return;
            }

            try {
                const response = await fetch('{{ route("ai.skills") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        experiences: experiences,
                        target_role: this.resume.target_role,
                        experience_level: this.resume.experience_level
                    })
                });
                const data = await response.json();
                this.resume.skills = data.skills || [];
            } catch (error) {
                alert('Error generating skills. Please try again.');
                console.error(error);
            }
        },

        async saveResume() {
            if (!this.resume.full_name || !this.resume.email) {
                alert('Please fill in at least your name and email.');
                return;
            }

            const updateUrlTemplate = '{{ route("ai-resume.update", ["resume" => "__ID__"]) }}';
            const url = this.resume.id
                ? updateUrlTemplate.replace('__ID__', this.resume.id)
                : '{{ route("ai-resume.store") }}';
            const method = this.resume.id ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.resume)
                });
                const data = await response.json();
                
                if (data.success) {
                    if (!this.resume.id) {
                        this.resume.id = data.resume.id;
                    }
                    alert('Resume saved successfully!');
                    this.reloadResumes(); // Reload resumes after save
                } else {
                    alert('Error saving resume. Please try again.');
                }
            } catch (error) {
                alert('Error saving resume. Please try again.');
                console.error(error);
            }
        },

        async analyzeResume() {
            try {
                const response = await fetch('{{ route("ai.analyze") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        resume_data: this.resume
                    })
                });
                const data = await response.json();
                
                // Display analysis results
                let analysisText = `Resume Score: ${data.analysis.score}/10\n\n`;
                analysisText += `Strengths:\n${data.analysis.strengths.join('\n')}\n\n`;
                analysisText += `Improvements:\n${data.analysis.improvements.join('\n')}\n\n`;
                analysisText += `Overall Feedback:\n${data.analysis.overall_feedback}`;
                
                alert(analysisText);
            } catch (error) {
                alert('Error analyzing resume. Please try again.');
                console.error(error);
            }
        },

        async generatePDF() {
            if (!this.resume.id) {
                alert('Please save your resume first before generating PDF.');
                return;
            }

            const pdfUrlTemplate = '{{ route("ai-resume.generate-pdf", ["resume" => "__ID__"]) }}';
            const pdfUrl = pdfUrlTemplate.replace('__ID__', this.resume.id);

            try {
                const response = await fetch(pdfUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                
                if (data.success && data.pdf_url) {
                    window.open(data.pdf_url, '_blank');
                } else {
                    alert('Error generating PDF. Please try again.');
                }
            } catch (error) {
                alert('Error generating PDF. Please try again.');
                console.error(error);
            }
        },

        async loadResume(id) {
            const showUrlTemplate = '{{ route("ai-resume.show", ["resume" => "__ID__"]) }}';
            const showUrl = showUrlTemplate.replace('__ID__', id);
            try {
                const response = await fetch(showUrl);
                const data = await response.json();
                this.resume = data.resume;
                this.showResumeList = false;
            } catch (error) {
                alert('Error loading resume. Please try again.');
                console.error(error);
            }
        },

        async duplicateResume(id) {
            const duplicateUrlTemplate = '{{ route("ai-resume.duplicate", ["resume" => "__ID__"]) }}';
            const duplicateUrl = duplicateUrlTemplate.replace('__ID__', id);
            try {
                const response = await fetch(duplicateUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    this.resume = data.resume;
                    this.showResumeList = false;
                    alert('Resume duplicated successfully!');
                    this.reloadResumes(); // Reload resumes after duplicate
                }
            } catch (error) {
                alert('Error duplicating resume. Please try again.');
                console.error(error);
            }
        },

        async deleteResume(id) {
            const deleteUrlTemplate = '{{ route("ai-resume.destroy", ["resume" => "__ID__"]) }}';
            const deleteUrl = deleteUrlTemplate.replace('__ID__', id);
            if (!confirm('Are you sure you want to delete this resume?')) {
                return;
            }

            try {
                const response = await fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    location.reload();
                    this.reloadResumes(); // Reload resumes after delete
                } else {
                    alert('Error deleting resume. Please try again.');
                }
            } catch (error) {
                alert('Error deleting resume. Please try again.');
                console.error(error);
            }
        },

        async reloadResumes() {
            try {
                const response = await fetch('{{ route('ai-resume.index') }}');
                const html = await response.text();
                // Parse resumes from returned HTML (or refactor to use API endpoint for resumes)
                // For now, reload the page
                location.reload();
            } catch (error) {
                alert('Error reloading resumes.');
            }
        }
    }
}
</script>

</body>
</html>