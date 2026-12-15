<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Models\PreQualificationSubmission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated dashboard with saved form submissions.
     */
    public function index(): View
    {
        $preQualifications = PreQualificationSubmission::query()
            ->latest()
            ->paginate(15, ['*'], 'prequal_page');

        $contacts = ContactSubmission::query()
            ->latest()
            ->paginate(15, ['*'], 'contact_page');

        $stats = [
            'total_prequal' => PreQualificationSubmission::count(),
            'total_contacts' => ContactSubmission::count(),
            'today_total' => PreQualificationSubmission::whereDate('created_at', today())->count()
                + ContactSubmission::whereDate('created_at', today())->count(),
        ];

        return view('dashboard', compact('preQualifications', 'contacts', 'stats'));
    }
}
