@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-main">
    <!-- Header -->
    <header class="gradient-primary shadow-large border-b border-pink-500/20">
        <div class="container mx-auto px-4 py-8">
            <div class="flex items-center justify-center gap-3">
                <div class="flex items-center gap-3 text-white">
                    <div class="p-2 bg-white/10 rounded-lg backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <div class="text-center">
                            <h1 class="text-4xl font-bold tracking-tight text-pink">Professional Resume Builder</h1>
                            <p class="text-white/90 text-lg mt-1">
                                Create beautiful LaTeX resumes and export directly to Overleaf
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
            <!-- Resume Form - Left Column -->
            <div class="xl:col-span-1">
                <div class="sticky top-8">
                    @include('resume.partials.form')
                </div>
            </div>

            <!-- Preview and Export - Right Columns -->
            <div class="xl:col-span-2 space-y-12">
                <!-- Resume Preview -->
                <div class="resume-preview-section xl:h-[650px]">
                    @include('resume.partials.preview')
                </div>

                <!-- Export Section -->
                <div class="resume-preview-section">
                    @include('resume.partials.export')
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section class="mt-20 bg-main-light rounded-xl shadow-large p-8 border border-pink-500/30">
            <h2 class="text-3xl font-bold text-center text-pink mb-8">
                Professional Resume Builder Features
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 card-pink hover:shadow-medium transition-all duration-300 animate-fade-in">
                    <div class="w-16 h-16 bg-pink/20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-pink mb-3 text-lg">LaTeX Generation</h3>
                    <p class="text-white/80 leading-relaxed">
                        Automatically converts your resume data into professional LaTeX format using the moderncv class.
                    </p>
                </div>
                <div class="text-center p-6 card-pink hover:shadow-medium transition-all duration-300 animate-fade-in">
                    <div class="w-16 h-16 bg-pink/20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-pink mb-3 text-lg">Overleaf Integration</h3>
                    <p class="text-white/80 leading-relaxed">
                        One-click export to Overleaf for advanced editing, collaboration, and PDF compilation.
                    </p>
                </div>
                <div class="text-center p-6 card-pink hover:shadow-medium transition-all duration-300 animate-fade-in">
                    <div class="w-16 h-16 bg-pink/20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <div class="w-8 h-8 bg-pink rounded-lg"></div>
                    </div>
                    <h3 class="font-semibold text-pink mb-3 text-lg">Live Preview</h3>
                    <p class="text-white/80 leading-relaxed">
                        See exactly how your resume will look as you build it with our real-time preview feature.
                    </p>
                </div>
            </div>
        </section>

        <!-- Instructions Section -->
        <section class="mt-16 bg-main-light rounded-xl p-8 border border-pink-500/30">
            <h2 class="text-2xl font-bold text-pink mb-6">How to Use</h2>
            <div class="space-y-4 text-white">
                <div class="flex items-start gap-4 p-4 card-pink">
                    <span class="flex-shrink-0 w-8 h-8 bg-pink text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                    <p class="leading-relaxed">Fill out your personal information, education, experience, and skills in the form.</p>
                </div>
                <div class="flex items-start gap-4 p-4 card-pink">
                    <span class="flex-shrink-0 w-8 h-8 bg-pink text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                    <p class="leading-relaxed">Watch your resume take shape in the live preview as you add information.</p>
                </div>
                <div class="flex items-start gap-4 p-4 card-pink">
                    <span class="flex-shrink-0 w-8 h-8 bg-pink text-white rounded-full flex items-center justify-center text-sm font-bold">3</span>
                    <p class="leading-relaxed">Click "Open in Overleaf" to export your resume as professional LaTeX code.</p>
                </div>
                <div class="flex items-start gap-4 p-4 card-pink">
                    <span class="flex-shrink-0 w-8 h-8 bg-pink text-white rounded-full flex items-center justify-center text-sm font-bold">4</span>
                    <p class="leading-relaxed">Edit further in Overleaf and compile to a beautiful PDF resume.</p>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-main-light border-t border-pink-500/30 mt-16 py-8">
        <div class="container mx-auto px-4 text-center text-white/80">
            <p class="mb-2 text-lg font-medium">
                Professional Resume Builder with Overleaf Integration
            </p>
            <p class="text-sm">
                Your data is processed locally and never stored on our servers. 
                <a 
                    href="https://www.overleaf.com/contact" 
                    target="_blank" 
                    rel="noopener noreferrer"
                    class="text-pink hover:text-pink-dark transition-colors ml-1 underline underline-offset-4"
                >
                    Get help with Overleaf
                </a>
            </p>
        </div>
    </footer>
</div>
@endsection
