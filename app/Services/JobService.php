<?php

namespace App\Services;

use App\Repositories\JobRepository;

class JobService
{
    public function __construct(private readonly JobRepository $jobRepository)
    {
    }

    public function parseBooleanQuery(string $query): array
    {
        $tokens = preg_split('/\s+/', trim($query)) ?: [];
        $include = [];
        $exclude = [];
        $any = [];
        $lastOp = null;
        foreach ($tokens as $t) {
            $up = strtoupper($t);
            if (in_array($up, ['AND', 'OR', 'NOT'], true)) { $lastOp = $up; continue; }
            if ($lastOp === 'NOT') $exclude[] = $t; elseif ($lastOp === 'OR') $any[] = $t; else $include[] = $t;
        }
        return compact('include', 'exclude', 'any');
    }

    public function searchJobs(string $query, ?array $filters = null): array
    {
        $filters = $filters ?? [];
        $parsed = $this->parseBooleanQuery($query);
        $jobs = $this->jobRepository->getJobs();

        $textMatch = function (string $text) use ($parsed): bool {
            $lower = mb_strtolower($text);
            $inc = array_reduce($parsed['include'], fn($c, $t) => $c && str_contains($lower, mb_strtolower($t)), true);
            $any = count($parsed['any']) === 0 || array_reduce($parsed['any'], fn($c, $t) => $c || str_contains($lower, mb_strtolower($t)), false);
            $exc = array_reduce($parsed['exclude'], fn($c, $t) => $c && !str_contains($lower, mb_strtolower($t)), true);
            return $inc && $any && $exc;
        };

        $result = array_values(array_filter($jobs, function ($j) use ($filters, $textMatch) {
            $haystack = ($j['title'] ?? '') . ' ' . ($j['company'] ?? '') . ' ' . ($j['location'] ?? '') . ' ' . implode(' ', $j['tags'] ?? []);
            if (!$textMatch($haystack)) return false;
            if (($filters['datePosted'] ?? null) === '24h' && ($j['postedAtHoursAgo'] ?? 0) > 24) return false;
            if (($filters['datePosted'] ?? null) === 'week' && ($j['postedAtHoursAgo'] ?? 0) > 24 * 7) return false;
            if (($filters['experience'] ?? null) === 'entry' && !self::hasTag($j, '/intern|entry/i')) return false;
            if (($filters['company'] ?? null) && $j['company'] !== $filters['company']) return false;
            if (($filters['location'] ?? null) && !str_contains(mb_strtolower($j['location'] ?? ''), mb_strtolower($filters['location']))) return false;
            if (($filters['remoteOnly'] ?? false) && !self::hasTag($j, '/remote/i')) return false;
            if (($filters['easyApplyOnly'] ?? false) && empty($j['easyApply'])) return false;
            return true;
        }));

        return $result;
    }

    private static function hasTag(array $job, string $pattern): bool
    {
        foreach (($job['tags'] ?? []) as $t) {
            if (preg_match($pattern, $t)) return true;
        }
        return false;
    }

    public function getSuggestions(string $q = ''): array
    {
        $all = $this->jobRepository->getSuggestions();
        if ($q === '') return array_slice($all, 0, 8);
        $ql = mb_strtolower($q);
        $filtered = array_values(array_filter($all, function ($s) use ($ql) {
            $label = mb_strtolower($s['label'] ?? '');
            $sub = mb_strtolower($s['sublabel'] ?? '');
            return str_contains($label, $ql) || str_contains($sub, $ql);
        }));
        return array_slice($filtered, 0, 8);
    }

    public function getAncillary(): array
    {
        return [
            'posts' => $this->jobRepository->getPosts(),
            'people' => $this->jobRepository->getPeople(),
            'groups' => $this->jobRepository->getGroups(),
            'companies' => $this->jobRepository->getCompanies(),
        ];
    }
}


