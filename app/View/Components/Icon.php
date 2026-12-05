<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Renders a Lucide icon inline.
 *
 * The SVG markup is generated at build time by the Vite plugin in
 * vite.config.js and cached in the compiled Blade views, so rendering an
 * icon never touches the filesystem at runtime. That matters on Render,
 * where the container filesystem is read-only and ephemeral.
 *
 * Usage: <x-icon name="heart-pulse" class="h-5 w-5" />
 */
class Icon extends Component
{
    /**
     * @param  string  $name  The Lucide icon name, without the .svg suffix.
     * @param  string  $class  Classes applied to the <svg> element.
     */
    public function __construct(
        public string $name,
        public string $class = 'h-5 w-5',
    ) {}

    /**
     * The inline SVG markup for the icon.
     */
    public function svg(): string
    {
        return Icons::svg($this->name, $this->class);
    }

    public function render(): View
    {
        return view('components.icon');
    }
}
