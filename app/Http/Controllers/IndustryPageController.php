<?php

namespace App\Http\Controllers;

use App\Models\Industry;
use Illuminate\View\View;

class IndustryPageController extends Controller
{
    /**
     * Render a published industry page from its template.
     */
    public function show(string $slug): View
    {
        $industry = Industry::query()
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        return view('frontend.industry-page', ['option' => $industry]);
    }
}
