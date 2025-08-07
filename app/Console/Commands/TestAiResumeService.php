<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AiResumeService;

class TestAiResumeService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:ai-resume';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the AI Resume Service functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing AI Resume Service...');

        try {
            $aiService = new AiResumeService();

            // Test summary generation
            $this->info('Testing summary generation...');
            $experiences = [
                'Developed and maintained web applications using PHP and Laravel',
                'Led a team of 5 developers to deliver projects on time',
                'Implemented CI/CD pipelines that reduced deployment time by 50%'
            ];

            $summary = $aiService->generateSummary($experiences, 'Software Engineer', 'Mid');
            $this->info('Generated Summary:');
            $this->line($summary);

            // Test skills generation
            $this->info('Testing skills generation...');
            $skills = $aiService->generateSkills($experiences, 'Software Engineer', 'Mid');
            $this->info('Generated Skills:');
            foreach ($skills as $skill) {
                $skillName = is_array($skill) ? ($skill['name'] ?? '') : $skill;
                if ($skillName) {
                    $this->line("- {$skillName}");
                }
            }

            // Test keywords generation
            $this->info('Testing keywords generation...');
            $keywords = $aiService->generateKeywords('Software Engineer', 'Technology');
            $this->info('Generated Keywords:');
            foreach ($keywords as $keyword) {
                $this->line("- {$keyword}");
            }

            $this->info('All tests passed successfully!');

        } catch (\Exception $e) {
            $this->error('Error testing AI service: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
