<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiResumeService;
use App\Models\AiResume;
use App\Models\WorkExperience;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AiResumeController extends Controller
{
    protected $aiResumeService;

    public function __construct(AiResumeService $aiResumeService)
    {
        $this->aiResumeService = $aiResumeService;
    }

    public function index(Request $request = null)
    {
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );
        Auth::login($user);

        // Get all resumes for the user
        $resumes = AiResume::where('user_id', $user->id)->with('workExperiences')->get();

        // If AJAX/API request, return JSON
        if ($request && $request->wantsJson()) {
            return response()->json(['resumes' => $resumes]);
        }

        return view('resume.builder', compact('resumes'));
    }

    public function show(AiResume $resume)
    {
        $resume->load('workExperiences');
        return response()->json(['resume' => $resume]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'target_role' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|in:Entry,Mid,Senior,Executive',
            'template' => 'nullable|string|in:modern,classic,creative',
            'professional_summary' => 'nullable|string',
            'skills' => 'nullable|array',
            'education' => 'nullable|array',
            'certifications' => 'nullable|array',
            'projects' => 'nullable|array',
            'languages' => 'nullable|array',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['template'] = $validated['template'] ?? 'modern';

        $resume = AiResume::create($validated);

        return response()->json([
            'success' => true,
            'resume' => $resume,
            'message' => 'Resume created successfully!'
        ]);
    }

    public function update(Request $request, AiResume $resume)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'target_role' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|in:Entry,Mid,Senior,Executive',
            'template' => 'nullable|string|in:modern,classic,creative',
            'professional_summary' => 'nullable|string',
            'skills' => 'nullable|array',
            'education' => 'nullable|array',
            'certifications' => 'nullable|array',
            'projects' => 'nullable|array',
            'languages' => 'nullable|array',
        ]);

        $resume->update($validated);

        return response()->json([
            'success' => true,
            'resume' => $resume,
            'message' => 'Resume updated successfully!'
        ]);
    }

    public function generateSummary(Request $request)
    {
        $request->validate([
            'experiences' => 'required|array',
            'target_role' => 'nullable|string',
            'experience_level' => 'nullable|string|in:Entry,Mid,Senior,Executive'
        ]);

        $summary = $this->aiResumeService->generateSummary(
            $request->experiences,
            $request->target_role ?? '',
            $request->experience_level ?? 'Entry'
        );

        return response()->json(['summary' => $summary]);
    }

    public function improveDescription(Request $request)
    {
        $request->validate([
            'job_title' => 'required|string',
            'description' => 'required|string',
            'target_role' => 'nullable|string',
            'company' => 'nullable|string',
            'achievements' => 'nullable|array'
        ]);

        $improvedText = $this->aiResumeService->improveDescription(
            $request->job_title,
            $request->description,
            $request->target_role ?? '',
            $request->company ?? '',
            $request->achievements ?? []
        );

        return response()->json(['description' => $improvedText]);
    }

    public function generateSkills(Request $request)
    {
        $request->validate([
            'experiences' => 'required|array',
            'target_role' => 'nullable|string',
            'experience_level' => 'nullable|string|in:Entry,Mid,Senior,Executive'
        ]);

        $skills = $this->aiResumeService->generateSkills(
            $request->experiences,
            $request->target_role ?? '',
            $request->experience_level ?? 'Entry'
        );

        return response()->json(['skills' => $skills]);
    }

    public function generateKeywords(Request $request)
    {
        $request->validate([
            'target_role' => 'required|string',
            'industry' => 'nullable|string'
        ]);

        $keywords = $this->aiResumeService->generateKeywords(
            $request->target_role,
            $request->industry ?? ''
        );

        return response()->json(['keywords' => $keywords]);
    }

    public function analyzeResume(Request $request)
    {
        $request->validate([
            'resume_data' => 'required|array'
        ]);

        $analysis = $this->aiResumeService->analyzeResume($request->resume_data);

        return response()->json(['analysis' => $analysis]);
    }

    public function generateCompleteResume(Request $request)
    {
        $request->validate([
            'resume_data' => 'required|array',
            'target_role' => 'required|string',
            'experience_level' => 'nullable|string|in:Entry,Mid,Senior,Executive'
        ]);

        $completeResume = $this->aiResumeService->generateCompleteResume(
            $request->resume_data,
            $request->target_role,
            $request->experience_level ?? 'Entry'
        );

        return response()->json(['resume' => $completeResume]);
    }

    public function storeWorkExperience(Request $request, AiResume $resume)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'description' => 'required|string',
            'achievements' => 'nullable|array',
            'technologies' => 'nullable|array',
            'team_size' => 'nullable|integer|min:1',
            'budget_managed' => 'nullable|numeric|min:0',
        ]);

        $workExperience = $resume->workExperiences()->create($validated);

        return response()->json([
            'success' => true,
            'work_experience' => $workExperience,
            'message' => 'Work experience added successfully!'
        ]);
    }

    public function updateWorkExperience(Request $request, WorkExperience $workExperience)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'description' => 'required|string',
            'achievements' => 'nullable|array',
            'technologies' => 'nullable|array',
            'team_size' => 'nullable|integer|min:1',
            'budget_managed' => 'nullable|numeric|min:0',
        ]);

        $workExperience->update($validated);

        return response()->json([
            'success' => true,
            'work_experience' => $workExperience,
            'message' => 'Work experience updated successfully!'
        ]);
    }

    public function deleteWorkExperience(WorkExperience $workExperience)
    {
        $workExperience->delete();

        return response()->json([
            'success' => true,
            'message' => 'Work experience deleted successfully!'
        ]);
    }

    public function generatePdf(AiResume $resume)
    {
        try {
            // Load the resume with relationships
            $resume->load('workExperiences');

            // Generate PDF using a service (you'll need to implement this)
            $pdfService = new \App\Services\PdfService();
            $pdfPath = $pdfService->generateResumePdf($resume);

            // Update resume with PDF path
            $resume->update(['pdf_path' => $pdfPath]);

            return response()->json([
                'success' => true,
                'pdf_url' => $resume->pdf_url,
                'message' => 'PDF generated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadPdf(AiResume $resume)
    {
        if (!$resume->hasPdfGenerated()) {
            return response()->json([
                'success' => false,
                'message' => 'PDF not found. Please generate the PDF first.'
            ], 404);
        }

        $filePath = public_path($resume->pdf_path);
        
        return response()->download($filePath, $resume->full_name . '_Resume.pdf');
    }

    public function duplicate(AiResume $resume)
    {
        $newResume = $resume->replicate();
        $newResume->full_name = $resume->full_name . ' (Copy)';
        $newResume->pdf_path = null; // Don't copy PDF
        $newResume->save();

        // Copy work experiences
        foreach ($resume->workExperiences as $experience) {
            $newExperience = $experience->replicate();
            $newExperience->ai_resume_id = $newResume->id;
            $newExperience->save();
        }

        return response()->json([
            'success' => true,
            'resume' => $newResume->load('workExperiences'),
            'message' => 'Resume duplicated successfully!'
        ]);
    }

    public function destroy(AiResume $resume)
    {
        // Delete associated PDF if exists
        if ($resume->hasPdfGenerated()) {
            Storage::disk('public')->delete($resume->pdf_path);
        }

        $resume->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resume deleted successfully!'
        ]);
    }
}