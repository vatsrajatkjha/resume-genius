<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\AiResumeController;

Route::get('/', [ResumeController::class, 'index'])->name('resume.index');

Route::prefix('api')->group(function () {
    Route::post('/resumes', [ResumeController::class, 'store'])->name('resume.store');
    Route::get('/resumes/{resume}', [ResumeController::class, 'show'])->name('resume.show');
    Route::put('/resumes/{resume}', [ResumeController::class, 'update'])->name('resume.update');
    Route::post('/generate-latex', [ResumeController::class, 'generateLatex'])->name('resume.generate-latex');
    Route::post('/export-overleaf', [ResumeController::class, 'exportToOverleaf'])->name('resume.export-overleaf');
});

// AI Resume Builder Routes
Route::prefix('ai-resume')->group(function () {
    Route::get('/', [AiResumeController::class, 'index'])->name('ai-resume.index');
    
    // Resume CRUD
    Route::post('/resumes', [AiResumeController::class, 'store'])->name('ai-resume.store');
    Route::get('/resumes/{resume}', [AiResumeController::class, 'show'])->name('ai-resume.show');
    Route::put('/resumes/{resume}', [AiResumeController::class, 'update'])->name('ai-resume.update');
    Route::delete('/resumes/{resume}', [AiResumeController::class, 'destroy'])->name('ai-resume.destroy');
    Route::post('/resumes/{resume}/duplicate', [AiResumeController::class, 'duplicate'])->name('ai-resume.duplicate');
    
    // Work Experience CRUD
    Route::post('/resumes/{resume}/work-experiences', [AiResumeController::class, 'storeWorkExperience'])->name('ai-resume.work-experience.store');
    Route::put('/work-experiences/{workExperience}', [AiResumeController::class, 'updateWorkExperience'])->name('ai-resume.work-experience.update');
    Route::delete('/work-experiences/{workExperience}', [AiResumeController::class, 'deleteWorkExperience'])->name('ai-resume.work-experience.destroy');
    
    // AI Features
    Route::post('/generate-summary', [AiResumeController::class, 'generateSummary'])->name('ai.summary');
    Route::post('/improve-description', [AiResumeController::class, 'improveDescription'])->name('ai.description');
    Route::post('/generate-skills', [AiResumeController::class, 'generateSkills'])->name('ai.skills');
    Route::post('/generate-keywords', [AiResumeController::class, 'generateKeywords'])->name('ai.keywords');
    Route::post('/analyze-resume', [AiResumeController::class, 'analyzeResume'])->name('ai.analyze');
    Route::post('/generate-complete-resume', [AiResumeController::class, 'generateCompleteResume'])->name('ai.complete-resume');
    
    // PDF Generation
    Route::post('/resumes/{resume}/generate-pdf', [AiResumeController::class, 'generatePdf'])->name('ai-resume.generate-pdf');
    Route::get('/resumes/{resume}/download-pdf', [AiResumeController::class, 'downloadPdf'])->name('ai-resume.download-pdf');
});

// Legacy routes for backward compatibility
Route::get('/ai-home', [AiResumeController::class, 'index'])->name('ai-resume.index');
Route::post('/ai/generate-summary', [AiResumeController::class, 'generateSummary'])->name('ai.summary');
Route::post('/ai/improve-description', [AiResumeController::class, 'improveDescription'])->name('ai.description');