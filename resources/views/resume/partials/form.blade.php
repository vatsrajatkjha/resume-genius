<div class="card-pink p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-1 text-pink">Resume Information</h2>
        <p class="text-white/80 text-sm">Fill in your details to create your professional resume</p>
    </div>
    <div class="space-y-8">
        <!-- Personal Information -->
        <div>
            <h3 class="text-xl font-semibold mb-4 text-pink">Personal Information</h3>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="fullName" class="block text-sm font-medium mb-1">Full Name *</label>
                    <input type="text" id="fullName" data-field="fullName" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="John Doe">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email *</label>
                    <input type="email" id="email" data-field="email" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="john@example.com">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
                    <input type="tel" id="phone" data-field="phone" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="+1 (555) 123-4567">
                </div>
                <div>
                    <label for="address" class="block text-sm font-medium mb-1">Address</label>
                    <textarea id="address" data-field="address" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" rows="2" placeholder="123 Main St, City, State 12345"></textarea>
                </div>
                <div>
                    <label for="website" class="block text-sm font-medium mb-1">Website</label>
                    <input type="url" id="website" data-field="website" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="https://example.com">
                </div>
                <div>
                    <label for="linkedin" class="block text-sm font-medium mb-1">LinkedIn</label>
                    <input type="url" id="linkedin" data-field="linkedin" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="https://linkedin.com/in/johndoe">
                </div>
                <div>
                    <label for="github" class="block text-sm font-medium mb-1">GitHub</label>
                    <input type="url" id="github" data-field="github" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" placeholder="https://github.com/johndoe">
                </div>
            </div>
        </div>
        <!-- Summary -->
        <div>
            <h3 class="text-xl font-semibold mb-4 text-pink">Professional Summary</h3>
            <div>
                <label for="summary" class="block text-sm font-medium mb-1">Summary</label>
                <textarea id="summary" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink" rows="4" placeholder="Brief professional summary..."></textarea>
            </div>
        </div>
        <!-- Education -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-pink">Education</h3>
                <button type="button" id="add-education" class="btn-pink px-4 py-2">+ Add Education</button>
            </div>
            <div id="education-container" class="space-y-4"></div>
        </div>
        <!-- Experience -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-pink">Experience</h3>
                <button type="button" id="add-experience" class="btn-pink px-4 py-2">+ Add Experience</button>
            </div>
            <div id="experience-container" class="space-y-4"></div>
        </div>
        <!-- Skills -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-pink">Skills</h3>
                <button type="button" id="add-skill" class="btn-pink px-4 py-2">+ Add Skill</button>
            </div>
            <div id="skills-container" class="space-y-4"></div>
        </div>
    </div>
</div>
