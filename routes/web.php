<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\AiResumeController;
use App\Http\Controllers\JobController;

// Job portal (converted from job-scope-connect)
Route::get('/', [JobController::class, 'index'])->name('job.index');
Route::get('/search', [JobController::class, 'search'])->name('job.search');
Route::get('/api/suggestions', [JobController::class, 'suggestions'])->name('job.suggestions');

// Resume builder kept under /resume
Route::get('/resume', [ResumeController::class, 'index'])->name('resume.index');

// AI Resume Builder Web Route
Route::get('/ai-home', [AiResumeController::class, 'home'])->name('ai-resume.home');

// API Routes (keep prefix for consistency)
Route::prefix('api')->group(function () {
    Route::post('/resumes', [ResumeController::class, 'store'])->name('resume.store');
    Route::get('/resumes/{resume}', [ResumeController::class, 'show'])->name('resume.show');
    Route::put('/resumes/{resume}', [ResumeController::class, 'update'])->name('resume.update');
    Route::post('/generate-latex', [ResumeController::class, 'generateLatex'])->name('resume.generate-latex');
    Route::post('/export-overleaf', [ResumeController::class, 'exportToOverleaf'])->name('resume.export-overleaf');

    // AI Resume API Routes
    Route::prefix('ai-resume')->group(function () {
        Route::get('/', [AiResumeController::class, 'index'])->name('ai-resume.index');
        Route::post('/resumes', [AiResumeController::class, 'store'])->name('ai-resume.store');
        Route::get('/resumes/{resume}', [AiResumeController::class, 'show'])->name('ai-resume.show');
        Route::put('/resumes/{resume}', [AiResumeController::class, 'update'])->name('ai-resume.update');
        Route::delete('/resumes/{resume}', [AiResumeController::class, 'destroy'])->name('ai-resume.destroy');
        Route::post('/resumes/{resume}/duplicate', [AiResumeController::class, 'duplicate'])->name('ai-resume.duplicate');
        Route::post('/resumes/{resume}/work-experiences', [AiResumeController::class, 'storeWorkExperience'])->name('ai-resume.work-experience.store');
        Route::put('/work-experiences/{workExperience}', [AiResumeController::class, 'updateWorkExperience'])->name('ai-resume.work-experience.update');
        Route::delete('/work-experiences/{workExperience}', [AiResumeController::class, 'deleteWorkExperience'])->name('ai-resume.work-experience.destroy');
        Route::post('/generate-summary', [AiResumeController::class, 'generateSummary'])->name('ai.summary');
        Route::post('/improve-description', [AiResumeController::class, 'improveDescription'])->name('ai.description');
        Route::post('/generate-skills', [AiResumeController::class, 'generateSkills'])->name('ai.skills');
        Route::post('/generate-keywords', [AiResumeController::class, 'generateKeywords'])->name('ai.keywords');
        Route::post('/analyze-resume', [AiResumeController::class, 'analyzeResume'])->name('ai.analyze');
        Route::post('/generate-complete-resume', [AiResumeController::class, 'generateCompleteResume'])->name('ai.complete-resume');
        Route::post('/resumes/{resume}/generate-pdf', [AiResumeController::class, 'generatePdf'])->name('ai-resume.generate-pdf');
        Route::get('/resumes/{resume}/download-pdf', [AiResumeController::class, 'downloadPdf'])->name('ai-resume.download-pdf');
    });
});
