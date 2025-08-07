import './bootstrap';

// Resume Builder Application
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the resume builder application
    window.ResumeBuilder = {
        data: {
            personalInfo: {
                fullName: '',
                email: '',
                phone: '',
                address: '',
                website: '',
                linkedin: '',
                github: ''
            },
            education: [],
            experience: [],
            skills: [],
            summary: ''
        },

        init() {
            this.bindEvents();
            this.updatePreview();
        },

        bindEvents() {
            // Personal info form events
            document.querySelectorAll('[data-field]').forEach(input => {
                input.addEventListener('input', (e) => {
                    const field = e.target.dataset.field;
                    const value = e.target.value;
                    this.updatePersonalInfo(field, value);
                });
            });

            // Summary form events
            const summaryTextarea = document.getElementById('summary');
            if (summaryTextarea) {
                summaryTextarea.addEventListener('input', (e) => {
                    this.updateSummary(e.target.value);
                });
            }

            // Add buttons
            document.getElementById('add-education')?.addEventListener('click', () => this.addEducation());
            document.getElementById('add-experience')?.addEventListener('click', () => this.addExperience());
            document.getElementById('add-skill')?.addEventListener('click', () => this.addSkill());

            // Export buttons
            document.getElementById('export-overleaf')?.addEventListener('click', () => {
                // Try to get the LaTeX code from the preview textarea
                const latex = document.getElementById('latex-code')?.value;
                if (!latex) {
                    window.showToast('Please generate LaTeX first!', 'error');
                    return;
                }
                // Create a form and submit to Overleaf
                const form = document.createElement('form');
                form.action = 'https://www.overleaf.com/docs';
                form.method = 'post';
                form.target = '_blank';
                form.style.display = 'none';

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'encoded_snip';
                input.value = encodeURIComponent(latex);

                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            });
            document.getElementById('preview-latex')?.addEventListener('click', () => this.previewLatex());
            document.getElementById('copy-latex')?.addEventListener('click', () => this.copyLatex());
        },

        updatePersonalInfo(field, value) {
            this.data.personalInfo[field] = value;
            this.updatePreview();
        },

        updateSummary(summary) {
            this.data.summary = summary;
            this.updatePreview();
        },

        addEducation() {
            const education = {
                id: Date.now().toString(),
                institution: '',
                degree: '',
                fieldOfStudy: '',
                startDate: '',
                endDate: '',
                gpa: '',
                achievements: []
            };
            
            this.data.education.push(education);
            this.renderEducationSection();
            this.updatePreview();
        },

        updateEducation(id, field, value) {
            const education = this.data.education.find(edu => edu.id === id);
            if (education) {
                education[field] = value;
                this.updatePreview();
            }
        },

        removeEducation(id) {
            this.data.education = this.data.education.filter(edu => edu.id !== id);
            this.renderEducationSection();
            this.updatePreview();
        },

        addExperience() {
            const experience = {
                id: Date.now().toString(),
                company: '',
                position: '',
                startDate: '',
                endDate: '',
                current: false,
                description: [''],
                location: ''
            };
            
            this.data.experience.push(experience);
            this.renderExperienceSection();
            this.updatePreview();
        },

        updateExperience(id, field, value) {
            const experience = this.data.experience.find(exp => exp.id === id);
            if (experience) {
                if (field === 'description') {
                    experience[field] = Array.isArray(value) ? value : value.split('\n');
                } else {
                    experience[field] = value;
                }
                this.updatePreview();
            }
        },

        removeExperience(id) {
            this.data.experience = this.data.experience.filter(exp => exp.id !== id);
            this.renderExperienceSection();
            this.updatePreview();
        },

        addSkill() {
            const skill = {
                id: Date.now().toString(),
                name: '',
                category: 'technical',
                level: 'intermediate'
            };
            
            this.data.skills.push(skill);
            this.renderSkillsSection();
            this.updatePreview();
        },

        updateSkill(id, field, value) {
            const skill = this.data.skills.find(s => s.id === id);
            if (skill) {
                skill[field] = value;
                this.updatePreview();
            }
        },

        removeSkill(id) {
            this.data.skills = this.data.skills.filter(s => s.id !== id);
            this.renderSkillsSection();
            this.updatePreview();
        },

        renderEducationSection() {
            const container = document.getElementById('education-container');
            if (!container) return;

            container.innerHTML = this.data.education.map((edu, index) => `
                <div class="card mb-4" data-education-id="${edu.id}">
                    <div class="card-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Education ${index + 1}</h3>
                            <button type="button" onclick="ResumeBuilder.removeEducation('${edu.id}')" class="inline-flex items-center justify-center bg-red-600 text-white hover:bg-red-700 h-9 px-3 rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="label">Institution</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.institution}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'institution', this.value)">
                            </div>
                            <div>
                                <label class="label">Degree</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.degree}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'degree', this.value)">
                            </div>
                            <div>
                                <label class="label">Field of Study</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.fieldOfStudy}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'fieldOfStudy', this.value)">
                            </div>
                            <div>
                                <label class="label">GPA</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.gpa}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'gpa', this.value)">
                            </div>
                            <div>
                                <label class="label">Start Date</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.startDate}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'startDate', this.value)">
                            </div>
                            <div>
                                <label class="label">End Date</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${edu.endDate}" onchange="ResumeBuilder.updateEducation('${edu.id}', 'endDate', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        },

        renderExperienceSection() {
            const container = document.getElementById('experience-container');
            if (!container) return;

            container.innerHTML = this.data.experience.map((exp, index) => `
                <div class="card mb-4" data-experience-id="${exp.id}">
                    <div class="card-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Experience ${index + 1}</h3>
                            <button type="button" onclick="ResumeBuilder.removeExperience('${exp.id}')" class="btn-pink px-3 py-1 text-sm">&times;</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="label">Company</label>
                                <input type="text" class="w-full border rounded-lg px-3 py-2" value="${exp.company}" onchange="ResumeBuilder.updateExperience('${exp.id}', 'company', this.value)">
                            </div>
                            <div>
                                <label class="label">Position</label>
                                <input type="text" class="w-full border rounded-lg px-3 py-2" value="${exp.position}" onchange="ResumeBuilder.updateExperience('${exp.id}', 'position', this.value)">
                            </div>
                            <div>
                                <label class="label">Location</label>
                                <input type="text" class="w-full border rounded-lg px-3 py-2" value="${exp.location}" onchange="ResumeBuilder.updateExperience('${exp.id}', 'location', this.value)">
                            </div>
                            <div>
                                <label class="label">Start Date</label>
                                <input type="text" class="w-full border rounded-lg px-3 py-2" value="${exp.startDate}" onchange="ResumeBuilder.updateExperience('${exp.id}', 'startDate', this.value)">
                            </div>
                            <div>
                                <label class="label">End Date</label>
                                <input type="text" class="w-full border rounded-lg px-3 py-2" value="${exp.endDate}" onchange="ResumeBuilder.updateExperience('${exp.id}', 'endDate', this.value)">
                            </div>
                            <div class="flex items-center mt-6">
                                <input type="checkbox" id="current-${exp.id}" ${exp.current ? 'checked' : ''} onchange="ResumeBuilder.updateExperience('${exp.id}', 'current', this.checked)">
                                <label for="current-${exp.id}" class="label ml-2">Current Position</label>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="label">Description</label>
                            <textarea class="w-full border rounded-lg px-3 py-2 resize-vertical" rows="3" onchange="ResumeBuilder.updateExperience('${exp.id}', 'description', this.value.split('\n'))">${(exp.description || []).join('\n')}</textarea>
                        </div>
                    </div>
                </div>
            `).join('');
        },

        renderSkillsSection() {
            const container = document.getElementById('skills-container');
            if (!container) return;

            container.innerHTML = this.data.skills.map((skill, index) => `
                <div class="card mb-4" data-skill-id="${skill.id}">
                    <div class="card-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Skill ${index + 1}</h3>
                            <button type="button" onclick="ResumeBuilder.removeSkill('${skill.id}')" class="btn btn-destructive btn-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="label">Skill Name</label>
                                <input type="text" class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" value="${skill.name}" onchange="ResumeBuilder.updateSkill('${skill.id}', 'name', this.value)">
                            </div>
                            <div>
                                <label class="label">Category</label>
                                <select class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" onchange="ResumeBuilder.updateSkill('${skill.id}', 'category', this.value)">
                                    <option value="technical" ${skill.category === 'technical' ? 'selected' : ''}>Technical</option>
                                    <option value="language" ${skill.category === 'language' ? 'selected' : ''}>Language</option>
                                    <option value="soft" ${skill.category === 'soft' ? 'selected' : ''}>Soft Skills</option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Level</label>
                                <select class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" onchange="ResumeBuilder.updateSkill('${skill.id}', 'level', this.value)">
                                    <option value="beginner" ${skill.level === 'beginner' ? 'selected' : ''}>Beginner</option>
                                    <option value="intermediate" ${skill.level === 'intermediate' ? 'selected' : ''}>Intermediate</option>
                                    <option value="advanced" ${skill.level === 'advanced' ? 'selected' : ''}>Advanced</option>
                                    <option value="expert" ${skill.level === 'expert' ? 'selected' : ''}>Expert</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        },

        updatePreview() {
            const preview = document.getElementById('resume-preview');
            if (!preview) return;

            const { personalInfo, education, experience, skills, summary } = this.data;

            preview.innerHTML = `
                <div class="space-y-6 bg-background p-6 rounded-lg border">
                    <!-- Header -->
                    <div class="text-center border-b-2 border-primary pb-4">
                        <h1 class="text-3xl font-bold text-foreground mb-2">
                            ${personalInfo.fullName || 'Your Name'}
                        </h1>
                        <div class="flex flex-wrap justify-center gap-4 text-sm text-muted-foreground">
                            ${personalInfo.email ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    ${personalInfo.email}
                                </div>
                            ` : ''}
                            ${personalInfo.phone ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    ${personalInfo.phone}
                                </div>
                            ` : ''}
                            ${personalInfo.address ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    ${personalInfo.address}
                                </div>
                            ` : ''}
                        </div>
                        <div class="flex flex-wrap justify-center gap-4 text-sm text-muted-foreground mt-2">
                            ${personalInfo.website ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                    </svg>
                                    ${personalInfo.website}
                                </div>
                            ` : ''}
                            ${personalInfo.linkedin ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                    ${personalInfo.linkedin}
                                </div>
                            ` : ''}
                            ${personalInfo.github ? `
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                    ${personalInfo.github}
                                </div>
                            ` : ''}
                        </div>
                    </div>

                    <!-- Summary -->
                    ${summary ? `
                        <div>
                            <h2 class="text-xl font-bold text-primary mb-3 border-b border-border pb-1">
                                Summary
                            </h2>
                            <p class="text-foreground leading-relaxed">${summary}</p>
                        </div>
                    ` : ''}

                    <!-- Education -->
                    ${education.length > 0 ? `
                        <div>
                            <h2 class="text-xl font-bold text-primary mb-3 border-b border-border pb-1">
                                Education
                            </h2>
                            <div class="space-y-3">
                                ${education.map(edu => `
                                    <div class="border-l-2 border-primary pl-4">
                                        <div class="flex justify-between items-start mb-1">
                                            <h3 class="font-semibold text-foreground">
                                                ${edu.degree || 'Degree'} in ${edu.fieldOfStudy || 'Field of Study'}
                                            </h3>
                                            <span class="text-sm text-muted-foreground">
                                                ${edu.startDate} - ${edu.endDate}
                                            </span>
                                        </div>
                                        <p class="text-muted-foreground font-medium">${edu.institution || 'Institution'}</p>
                                        ${edu.gpa ? `<p class="text-sm text-muted-foreground">GPA: ${edu.gpa}</p>` : ''}
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}

                    <!-- Experience -->
                    ${experience.length > 0 ? `
                        <div>
                            <h2 class="text-xl font-bold text-pink mb-3 border-b border-border pb-1">
                                Experience
                            </h2>
                            <div class="space-y-3">
                                ${experience.map(exp => `
                                    <div class="border-l-2 border-pink pl-4">
                                        <div class="flex justify-between items-start mb-1">
                                            <h3 class="font-semibold text-foreground">${exp.position || 'Position'}</h3>
                                            <span class="text-sm text-muted-foreground">
                                                ${exp.startDate} - ${exp.current ? 'Present' : exp.endDate}
                                            </span>
                                        </div>
                                        <p class="text-muted-foreground font-medium">${exp.company || 'Company'}</p>
                                        ${exp.location ? `<p class="text-sm text-muted-foreground">${exp.location}</p>` : ''}
                                        ${(exp.description && exp.description.length > 0) ? `
                                            <ul class="list-disc pl-5 space-y-1 mt-2 text-sm text-white">
                                                ${exp.description.map(desc => `<li>${desc}</li>`).join('')}
                                            </ul>
                                        ` : ''}
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}

                    <!-- Skills -->
                    ${skills.length > 0 ? `
                        <div>
                            <h2 class="text-xl font-bold text-primary mb-3 border-b border-border pb-1">
                                Skills
                            </h2>
                            <div class="space-y-2">
                                ${(() => {
                                    const categories = {};
                                    skills.forEach(skill => {
                                        if (!categories[skill.category]) {
                                            categories[skill.category] = [];
                                        }
                                        categories[skill.category].push(skill);
                                    });
                                    
                                    return Object.entries(categories).map(([category, categorySkills]) => `
                                        <div>
                                            <h3 class="font-semibold text-foreground capitalize">${category}</h3>
                                            <p class="text-muted-foreground">${categorySkills.map(s => s.name).join(', ')}</p>
                                        </div>
                                    `).join('');
                                })()}
                            </div>
                        </div>
                    ` : ''}
                </div>
            `;
        },

        async previewLatex() {
            try {
                const response = await fetch('/api/generate-latex', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(this.data)
                });

                const result = await response.json();

                if (result.success) {
                    const latexPreview = document.getElementById('latex-preview');
                    const latexCode = document.getElementById('latex-code');
                    
                    latexCode.value = result.latex;
                    latexPreview.classList.remove('hidden');
                    
                    showToast('LaTeX code generated successfully!', 'success');
                } else {
                    showToast('Failed to generate LaTeX code', 'error');
                }
            } catch (error) {
                console.error('Error generating LaTeX:', error);
                showToast('Error generating LaTeX code', 'error');
            }
        },

        copyLatex() {
            const latexCode = document.getElementById('latex-code');
            latexCode.select();
            document.execCommand('copy');
            showToast('LaTeX code copied to clipboard!', 'success');
        },

        async exportToOverleaf() {
            try {
                const response = await fetch('/api/export-overleaf', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(this.data)
                });

                const result = await response.json();

                if (result.success) {
                    // Create a hidden form to POST to Overleaf
                    const form = document.createElement('form');
                    form.action = 'https://www.overleaf.com/docs';
                    form.method = 'post';
                    form.target = '_blank';
                    form.style.display = 'none';

                    // Add the encoded LaTeX content
                    const snipInput = document.createElement('input');
                    snipInput.type = 'hidden';
                    snipInput.name = 'encoded_snip';
                    snipInput.value = result.encoded_content;
                    form.appendChild(snipInput);

                    // Optional: Specify TeX engine
                    const engineInput = document.createElement('input');
                    engineInput.type = 'hidden';
                    engineInput.name = 'engine';
                    engineInput.value = 'pdflatex';
                    form.appendChild(engineInput);

                    // Add welcome comment
                    const commentInput = document.createElement('input');
                    commentInput.type = 'hidden';
                    commentInput.name = 'comment';
                    commentInput.value = 'Generated by Professional Resume Builder - Edit and compile in Overleaf';
                    form.appendChild(commentInput);

                    // Submit the form
                    document.body.appendChild(form);
                    form.submit();
                    document.body.removeChild(form);

                    showToast('Resume exported to Overleaf successfully!', 'success');
                } else {
                    showToast('Failed to export resume', 'error');
                }
            } catch (error) {
                console.error('Error exporting to Overleaf:', error);
                showToast('Error exporting resume', 'error');
            }
        }
    };

    // Initialize the application
    window.ResumeBuilder.init();
});
