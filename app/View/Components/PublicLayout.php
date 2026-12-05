<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The public page layout: navbar, content slot and footer.
 */
class PublicLayout extends Component
{
    /**
     * The page title shown in the browser tab.
     */
    public ?string $title;

    public function __construct(?string $title = null)
    {
        $this->title = $title;
    }

    public function render(): View
    {
        return view('layouts.public');
    }
}
