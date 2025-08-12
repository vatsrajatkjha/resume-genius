<?php

namespace App\Http\Controllers;

use App\Services\JobService;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct(private readonly JobService $jobService)
    {
    }

    public function index()
    {
        return view('job.index');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'jobs');
        $selectedJobId = (string) $request->query('jid', '');
        $filters = [
            'datePosted' => $request->query('datePosted'),
            'experience' => $request->query('experience'),
            'company' => $request->query('company'),
            'location' => $request->query('loc') ?: $request->query('location'),
            'remoteOnly' => (bool) $request->query('remoteOnly'),
            'easyApplyOnly' => (bool) $request->query('easyApplyOnly'),
        ];
        $jobs = $this->jobService->searchJobs($q, $filters);
        $ancillary = $this->jobService->getAncillary();
        return view('job.search', [
            'q' => $q,
            'jobs' => $jobs,
            'filters' => $filters,
            'type' => $type,
            'selectedJobId' => $selectedJobId,
            'posts' => $ancillary['posts'],
            'people' => $ancillary['people'],
            'groups' => $ancillary['groups'],
            'companies' => $ancillary['companies'],
        ]);
    }

    public function suggestions(Request $request)
    {
        $q = (string) $request->query('q', '');
        return response()->json($this->jobService->getSuggestions($q));
    }
}


