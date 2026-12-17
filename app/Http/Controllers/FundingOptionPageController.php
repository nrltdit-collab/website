<?php

namespace App\Http\Controllers;

use App\Models\FundingOption;
use Illuminate\View\View;

class FundingOptionPageController extends Controller
{
    /**
     * Render a published funding option page from its template.
     */
    public function show(string $slug): View
    {
        $option = FundingOption::query()
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        return view('frontend.funding-page', ['option' => $option]);
    }
}
