<?php

namespace App\Services;

use App\Models\AiResume;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfService
{
    /**
     * Generate a professional PDF resume
     *
     * @param AiResume $resume
     * @return string
     */
    public function generateResumePdf(AiResume $resume): string
    {
        // Generate HTML content using the template
        $html = $this->generateResumeHtml($resume);
        
        // For now, we'll create an HTML file that can be converted to PDF
        // In a production environment, you'd use a library like DomPDF or wkhtmltopdf
        
        $filename = 'resumes/' . Str::slug($resume->full_name) . '_' . time() . '.html';
        
        // Store the HTML file
        Storage::disk('public')->put($filename, $html);
        
        return $filename;
    }

    /**
     * Generate HTML content for the resume
     *
     * @param AiResume $resume
     * @return string
     */
    private function generateResumeHtml(AiResume $resume): string
    {
        $template = $resume->template ?? 'modern';
        
        // Try to use the template view, fallback to simple HTML if template doesn't exist
        try {
            return view("resume.templates.{$template}", compact('resume'))->render();
        } catch (\Exception $e) {
            // Fallback to simple HTML generation
            return $this->generateSimpleHtml($resume);
        }
    }

    /**
     * Generate a simple HTML resume (fallback)
     *
     * @param AiResume $resume
     * @return string
     */
    private function generateSimpleHtml(AiResume $resume): string
    {
        $html = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($resume->full_name) . ' - Resume</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; line-height: 1.6; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                .name { font-size: 28px; font-weight: bold; margin-bottom: 10px; }
                .contact { font-size: 14px; color: #666; }
                .section { margin-bottom: 25px; }
                .section-title { font-size: 18px; font-weight: bold; border-bottom: 1px solid #ccc; margin-bottom: 15px; padding-bottom: 5px; }
                .job { margin-bottom: 20px; }
                .job-title { font-weight: bold; font-size: 16px; }
                .job-company { font-weight: bold; color: #333; }
                .job-dates { color: #666; font-style: italic; }
                .job-description { margin-top: 10px; }
                .skills { display: flex; flex-wrap: wrap; gap: 10px; }
                .skill { background: #f0f0f0; padding: 5px 10px; border-radius: 15px; font-size: 12px; }
                .summary { font-style: italic; color: #555; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="name">' . htmlspecialchars($resume->full_name) . '</div>
                <div class="contact">
                    ' . htmlspecialchars($resume->email) . ' | ' . htmlspecialchars($resume->phone ?? '') . '
                    ' . ($resume->website ? ' | ' . htmlspecialchars($resume->website) : '') . '
                    ' . ($resume->linkedin ? ' | ' . htmlspecialchars($resume->linkedin) : '') . '
                </div>
            </div>';

        // Professional Summary
        if ($resume->professional_summary) {
            $html .= '
            <div class="section">
                <div class="section-title">Professional Summary</div>
                <div class="summary">' . nl2br(htmlspecialchars($resume->professional_summary)) . '</div>
            </div>';
        }

        // Work Experience
        if ($resume->workExperiences->count() > 0) {
            $html .= '<div class="section"><div class="section-title">Work Experience</div>';
            
            foreach ($resume->workExperiences as $experience) {
                $html .= '
                <div class="job">
                    <div class="job-title">' . htmlspecialchars($experience->job_title) . '</div>
                    <div class="job-company">' . htmlspecialchars($experience->company) . 
                    ($experience->location ? ' - ' . htmlspecialchars($experience->location) : '') . '</div>
                    <div class="job-dates">' . htmlspecialchars($experience->date_range) . '</div>
                    <div class="job-description">' . nl2br(htmlspecialchars($experience->description)) . '</div>
                </div>';
            }
            
            $html .= '</div>';
        }

        // Skills
        if ($resume->skills && count($resume->skills) > 0) {
            $html .= '<div class="section"><div class="section-title">Skills</div><div class="skills">';
            
            foreach ($resume->skills as $skill) {
                $skillName = is_array($skill) ? ($skill['name'] ?? '') : $skill;
                if ($skillName) {
                    $html .= '<span class="skill">' . htmlspecialchars($skillName) . '</span>';
                }
            }
            
            $html .= '</div></div>';
        }

        // Education
        if ($resume->education && count($resume->education) > 0) {
            $html .= '<div class="section"><div class="section-title">Education</div>';
            
            foreach ($resume->education as $edu) {
                $html .= '
                <div class="job">
                    <div class="job-title">' . htmlspecialchars($edu['degree'] ?? '') . '</div>
                    <div class="job-company">' . htmlspecialchars($edu['institution'] ?? '') . '</div>
                    <div class="job-dates">' . htmlspecialchars($edu['start_date'] ?? '') . ' - ' . htmlspecialchars($edu['end_date'] ?? '') . '</div>
                </div>';
            }
            
            $html .= '</div>';
        }

        $html .= '</body></html>';
        
        return $html;
    }
}
