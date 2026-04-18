<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    private function getProjects(): array
    {
        return require app_path('Data/projects.php');
    }

    private function getInternships(): array
    {
        return require app_path('Data/internships.php');
    }

    // ── Root ──────────────────────────────────────────────────────────────────

    public function index()
    {
        if (!session('profile')) {
            return redirect()->route('onboarding');
        }
        return redirect()->route('feed');
    }

    // ── Onboarding ────────────────────────────────────────────────────────────

    public function onboarding()
    {
        if (session('profile')) {
            return redirect()->route('feed');
        }
        return view('onboarding');
    }

    public function saveProfile(Request $request)
    {
        $request->validate([
            'year'      => 'required|integer|in:1,2,3',
            'skills'    => 'required|array|min:1',
            'interests' => 'required|array|min:1',
        ]);

        session([
            'profile' => [
                'year'      => (int) $request->year,
                'skills'    => $request->skills,
                'interests' => $request->interests,
            ],
        ]);

        return redirect()->route('feed');
    }

    // ── Feed ──────────────────────────────────────────────────────────────────

    public function feed(Request $request)
    {
        $profile    = session('profile');
        $myProjects = session('my_projects', []);
        $projects   = $this->getProjects();

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $year      = $profile['year'];
        $skills    = $profile['skills'] ?? [];
        $interests = $profile['interests'] ?? [];

        // Filter
        $filtered = array_filter($projects, function ($p) use ($year, $myProjects) {
            if (isset($myProjects[$p['id']]) && $myProjects[$p['id']] === 'completed') return false;
            if (!in_array($year, $p['year'])) return false;
            if ($year === 1 && $p['difficulty'] === 'Stretch') return false;
            return true;
        });

        // Sort: interest match + python boost
        usort($filtered, function ($a, $b) use ($interests, $skills) {
            $aScore = count(array_intersect($a['interests'], $interests));
            $bScore = count(array_intersect($b['interests'], $interests));
            $aPython = (in_array('Python', $skills) && in_array('Python', $a['skillsRequired'])) ? 2 : 0;
            $bPython = (in_array('Python', $skills) && in_array('Python', $b['skillsRequired'])) ? 2 : 0;
            return ($bScore + $bPython) - ($aScore + $aPython);
        });

        return view('feed', [
            'profile'    => $profile,
            'projects'   => array_values($filtered),
            'myProjects' => $myProjects,
        ]);
    }

    // ── Internships ───────────────────────────────────────────────────────────

    public function internships()
    {
        if (!session('profile')) {
            return redirect()->route('onboarding');
        }
        return view('internships', [
            'internships' => $this->getInternships(),
        ]);
    }

    // ── My Projects ───────────────────────────────────────────────────────────

    public function myProjects()
    {
        $profile    = session('profile');
        $myProjects = session('my_projects', []);

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $allProjects = $this->getProjects();
        $projectMap  = [];
        foreach ($allProjects as $p) {
            $projectMap[$p['id']] = $p;
        }

        $started   = [];
        $completed = [];
        foreach ($myProjects as $id => $status) {
            if (!isset($projectMap[$id])) continue;
            if ($status === 'started')   $started[]   = $projectMap[$id];
            if ($status === 'completed') $completed[] = $projectMap[$id];
        }

        $stats = [
            'Normal'  => count(array_filter($completed, fn($p) => $p['difficulty'] === 'Normal')),
            'Good'    => count(array_filter($completed, fn($p) => $p['difficulty'] === 'Good')),
            'Stretch' => count(array_filter($completed, fn($p) => $p['difficulty'] === 'Stretch')),
        ];

        return view('my-projects', [
            'profile'    => $profile,
            'myProjects' => $myProjects,
            'started'    => $started,
            'completed'  => $completed,
            'stats'      => $stats,
            'projectMap' => $projectMap,
        ]);
    }

    // ── Profile ───────────────────────────────────────────────────────────────

    public function profile()
    {
        $profile = session('profile');
        if (!$profile) {
            return redirect()->route('onboarding');
        }
        return view('profile', ['profile' => $profile]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'year'      => 'required|integer|in:1,2,3',
            'skills'    => 'required|array|min:1',
            'interests' => 'required|array|min:1',
        ]);

        session([
            'profile' => [
                'year'      => (int) $request->year,
                'skills'    => $request->skills,
                'interests' => $request->interests,
            ],
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated!');
    }

    // ── Project Status ────────────────────────────────────────────────────────

    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:started,completed,remove',
        ]);

        $myProjects = session('my_projects', []);

        if ($request->status === 'remove') {
            unset($myProjects[$id]);
        } else {
            $myProjects[$id] = $request->status;
        }

        session(['my_projects' => $myProjects]);

        return redirect()->back();
    }

    // ── Reset ─────────────────────────────────────────────────────────────────

    public function reset()
    {
        session()->forget(['profile', 'my_projects']);
        return redirect()->route('onboarding');
    }
}
