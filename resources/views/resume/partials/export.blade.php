<div class="card-pink resume-preview-section">
    <div class="bg-pink rounded-t-xl p-6 text-white">
        <h2 class="text-2xl font-bold">Export to Overleaf</h2>
        <p class="text-white/80 text-sm">Generate LaTeX code and export directly to Overleaf</p>
    </div>
    <div class="p-8 space-y-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <button type="button" id="export-overleaf" class="flex-1 btn-pink px-6 py-3 text-lg font-semibold flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Open in Overleaf
            </button>
            <button type="button" id="preview-latex" class="flex-1 border border-pink bg-main-light rounded-lg px-6 py-3 text-lg font-semibold hover:bg-pink hover:text-white transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Preview LaTeX
            </button>
        </div>
        <div id="latex-preview" class="hidden">
            <div class="flex justify-between items-center mb-2">
                <h3 class="text-lg font-semibold">LaTeX Code</h3>
                <button type="button" id="copy-latex" class="border border-pink bg-main-light rounded-lg px-4 py-2 text-sm font-medium hover:bg-pink hover:text-white transition flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    Copy
                </button>
            </div>
            <textarea id="latex-code" class="w-full border rounded-lg px-3 py-2 font-mono text-sm bg-main-light text-white" rows="20" readonly></textarea>
        </div>
        <div class="bg-main-light rounded-lg p-4">
            <h3 class="font-semibold mb-2 text-pink">Instructions</h3>
            <ol class="text-sm text-white/80 space-y-1 list-decimal list-inside">
                <li>Fill in your resume information in the form above</li>
                <li>Click "Open in Overleaf" to export your resume</li>
                <li>Edit and customize your resume in Overleaf</li>
                <li>Compile to generate a professional PDF</li>
            </ol>
        </div>
    </div>
</div>
