<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use App\Models\DirectorMessage;
use App\Models\Team;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display the our team page.
     */
    public function index(): View
    {
        Team::ensureLatestTeamUpdates();

        // Get active director message
        $director = DirectorMessage::where('is_active', true)
            ->latest()
            ->first();

        // Get active team members ordered by custom order
        $teams = Team::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        // Get company information
        $companyInfo = CompanyInfo::getInfo();

        return view('pages.our-team', compact('director', 'teams', 'companyInfo'));
    }
}
