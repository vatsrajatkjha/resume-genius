<?php

namespace App\Services;

use Gemini;
use Exception;
use Illuminate\Support\Facades\Log;

class AiResumeService
{
    protected $client;

    /**
     * Constructor to initialize the Gemini client.
     */
    public function __construct()
    {
        $apiKey = config('services.gemini.api_key');
        if (empty($apiKey)) {
            throw new Exception('Gemini API key is not set in your .env file.');
        }
        $this->client = Gemini::client($apiKey);
    }

    /**
     * Generates a professional summary based on work experience and target role.
     *
     * @param array $experiences An array of work experience descriptions.
     * @param string $targetRole The target role for the resume.
     * @param string $experienceLevel The experience level (Entry, Mid, Senior, Executive).
     * @return string
     */
    public function generateSummary(array $experiences, string $targetRole = '', string $experienceLevel = 'Entry'): string
    {
        $experienceText = implode("\n- ", $experiences);
        $roleContext = $targetRole ? " for a {$experienceLevel} level {$targetRole} position" : '';

        $prompt = "You are an expert resume writer specializing in creating compelling professional summaries. 
        
        Based on the following work history, write a professional summary that is:
        - 3-4 sentences long
        - Achievement-oriented and impactful
        - Tailored to the target role and experience level
        - Uses strong action verbs
        - Highlights key skills and accomplishments
        - Professional and confident in tone
        
        Target Role: {$targetRole}
        Experience Level: {$experienceLevel}
        
        Work History:
        - {$experienceText}
        
        Write only the summary text without any markdown formatting or additional text.";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            return $result->text();
        } catch (Exception $e) {
            Log::error('Gemini API Error in generateSummary: ' . $e->getMessage());
            return "Error: Could not generate summary. Please check the application logs.";
        }
    }

    /**
     * Improves a single work experience description with role-specific optimization.
     *
     * @param string $jobTitle
     * @param string $originalDescription
     * @param string $targetRole
     * @param string $company
     * @param array $achievements
     * @return string
     */
    public function improveDescription(string $jobTitle, string $originalDescription, string $targetRole = '', string $company = '', array $achievements = []): string
    {
        $achievementsText = !empty($achievements) ? "\n\nKey Achievements:\n" . implode("\n", $achievements) : '';
        $roleContext = $targetRole ? " optimized for a {$targetRole} position" : '';

        $prompt = "You are a professional career coach and resume expert. Rewrite the following job description to be more achievement-oriented and impactful for a resume.
        
        Requirements:
        - Use strong action verbs (e.g., 'Developed', 'Implemented', 'Led', 'Managed', 'Optimized')
        - Quantify results where possible (e.g., 'increased efficiency by 25%', 'managed team of 8 people')
        - Focus on achievements and outcomes, not just responsibilities
        - Make it relevant to the target role
        - Use bullet points (with '-')
        - Keep each bullet point concise but impactful
        - Professional tone
        
        Job Title: {$jobTitle}
        Company: {$company}
        Target Role: {$targetRole}
        Original Description: \"{$originalDescription}\"{$achievementsText}
        
        Improved Description:";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            return $result->text();
        } catch (Exception $e) {
            Log::error('Gemini API Error in improveDescription: ' . $e->getMessage());
            return "Error: Could not improve description. Please check the application logs.";
        }
    }

    /**
     * Generates role-specific skills based on work experience and target role.
     *
     * @param array $experiences
     * @param string $targetRole
     * @param string $experienceLevel
     * @return array
     */
    public function generateSkills(array $experiences, string $targetRole = '', string $experienceLevel = 'Entry'): array
    {
        $experienceText = implode("\n", $experiences);

        $prompt = "You are an expert career coach. Based on the following work experience and target role, generate a comprehensive list of relevant skills.
        
        Requirements:
        - Include technical skills, soft skills, and industry-specific skills
        - Prioritize skills relevant to the target role
        - Consider the experience level (Entry level should focus on foundational skills, Senior level on leadership/advanced skills)
        - Return as a JSON array of skill objects with 'name' and 'category' fields
        - Categories should be: Technical, Soft Skills, Industry-Specific, Tools & Technologies
        
        Target Role: {$targetRole}
        Experience Level: {$experienceLevel}
        Work Experience:
        {$experienceText}
        
        Return only the JSON array, no additional text.";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            $skillsJson = $result->text();
            
            // Clean up the response and parse JSON
            $skillsJson = trim($skillsJson);
            if (strpos($skillsJson, '```json') !== false) {
                $skillsJson = preg_replace('/```json\s*|\s*```/', '', $skillsJson);
            }
            
            $skills = json_decode($skillsJson, true);
            return is_array($skills) ? $skills : [];
        } catch (Exception $e) {
            Log::error('Gemini API Error in generateSkills: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Generates role-specific keywords for ATS optimization.
     *
     * @param string $targetRole
     * @param string $industry
     * @return array
     */
    public function generateKeywords(string $targetRole, string $industry = ''): array
    {
        $prompt = "You are an expert in ATS (Applicant Tracking System) optimization. Generate relevant keywords for a resume targeting the specified role.
        
        Requirements:
        - Include job-specific keywords
        - Include industry-standard terms
        - Include both technical and soft skill keywords
        - Return as a JSON array of strings
        - Focus on terms that ATS systems commonly look for
        
        Target Role: {$targetRole}
        Industry: {$industry}
        
        Return only the JSON array, no additional text.";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            $keywordsJson = $result->text();
            
            // Clean up the response and parse JSON
            $keywordsJson = trim($keywordsJson);
            if (strpos($keywordsJson, '```json') !== false) {
                $keywordsJson = preg_replace('/```json\s*|\s*```/', '', $keywordsJson);
            }
            
            $keywords = json_decode($keywordsJson, true);
            return is_array($keywords) ? $keywords : [];
        } catch (Exception $e) {
            Log::error('Gemini API Error in generateKeywords: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Analyzes resume content and provides improvement suggestions.
     *
     * @param array $resumeData
     * @return array
     */
    public function analyzeResume(array $resumeData): array
    {
        $resumeText = json_encode($resumeData, JSON_PRETTY_PRINT);

        $prompt = "You are an expert resume reviewer. Analyze the following resume data and provide specific improvement suggestions.
        
        Provide feedback on:
        1. Content strength and relevance
        2. Achievement quantification
        3. Keyword optimization
        4. Professional summary effectiveness
        5. Overall impact
        
        Resume Data:
        {$resumeText}
        
        Return as a JSON object with 'score' (1-10), 'strengths' (array), 'improvements' (array), and 'overall_feedback' (string).";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            $analysisJson = $result->text();
            
            // Clean up the response and parse JSON
            $analysisJson = trim($analysisJson);
            if (strpos($analysisJson, '```json') !== false) {
                $analysisJson = preg_replace('/```json\s*|\s*```/', '', $analysisJson);
            }
            
            $analysis = json_decode($analysisJson, true);
            return is_array($analysis) ? $analysis : [
                'score' => 0,
                'strengths' => [],
                'improvements' => [],
                'overall_feedback' => 'Unable to analyze resume at this time.'
            ];
        } catch (Exception $e) {
            Log::error('Gemini API Error in analyzeResume: ' . $e->getMessage());
            return [
                'score' => 0,
                'strengths' => [],
                'improvements' => [],
                'overall_feedback' => 'Error analyzing resume. Please check the application logs.'
            ];
        }
    }

    /**
     * Generates a complete resume based on provided data and target role.
     *
     * @param array $resumeData
     * @param string $targetRole
     * @param string $experienceLevel
     * @return array
     */
    public function generateCompleteResume(array $resumeData, string $targetRole, string $experienceLevel = 'Entry'): array
    {
        $resumeText = json_encode($resumeData, JSON_PRETTY_PRINT);

        $prompt = "You are an expert resume writer. Generate a complete, professional resume based on the provided data.
        
        Requirements:
        - Optimize all content for the target role
        - Ensure ATS-friendly formatting
        - Use strong action verbs and quantify achievements
        - Create compelling professional summary
        - Optimize work experience descriptions
        - Suggest relevant skills and keywords
        - Maintain professional tone throughout
        
        Target Role: {$targetRole}
        Experience Level: {$experienceLevel}
        Resume Data:
        {$resumeText}
        
        Return as a JSON object with optimized sections: 'summary', 'work_experience', 'skills', 'keywords'.";

        try {
            $result = $this->client->generativeModel('gemini-1.5-flash-latest')->generateContent($prompt);
            $resumeJson = $result->text();
            
            // Clean up the response and parse JSON
            $resumeJson = trim($resumeJson);
            if (strpos($resumeJson, '```json') !== false) {
                $resumeJson = preg_replace('/```json\s*|\s*```/', '', $resumeJson);
            }
            
            $resume = json_decode($resumeJson, true);
            return is_array($resume) ? $resume : [];
        } catch (Exception $e) {
            Log::error('Gemini API Error in generateCompleteResume: ' . $e->getMessage());
            return [];
        }
    }
}