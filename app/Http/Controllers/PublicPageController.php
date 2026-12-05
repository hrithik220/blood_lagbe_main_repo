<?php

namespace App\Http\Controllers;

use App\Services\StatsService;
use Illuminate\Contracts\View\View;

class PublicPageController extends Controller
{
    public function __construct(
        private readonly StatsService $stats,
    ) {}

    /**
     * The landing page.
     */
    public function home(): View
    {
        return view('welcome', [
            'stats' => $this->stats->landingStats(),
        ]);
    }

    /**
     * The about page.
     */
    public function about(): View
    {
        return view('public.about', [
            'stats' => $this->stats->landingStats(),
        ]);
    }

    /**
     * The donation guide, covering tips and eligibility.
     */
    public function donationTips(): View
    {
        return view('public.donation-tips', [
            'gapDays' => (int) config('bloodlagbe.donation_gap_days'),
        ]);
    }

    /**
     * The contact page.
     */
    public function contact(): View
    {
        return view('public.contact');
    }
}
