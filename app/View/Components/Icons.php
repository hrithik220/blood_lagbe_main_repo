<?php

namespace App\View\Components;

/**
 * Resolves Lucide icon markup for the <x-icon> Blade component.
 *
 * The icon bodies are written to a generated PHP file by the Vite plugin
 * during the asset build, which keeps the lookup out of the request path.
 * The fallback below keeps the application rendering if the generated file
 * is missing, for example before the first asset build.
 */
class Icons
{
    /**
     * Path to the generated icon map.
     */
    private const GENERATED = 'icons/icons.generated.php';

    /**
     * The icon map, loaded once per request.
     *
     * @var array<string, string>|null
     */
    private static ?array $icons = null;

    /**
     * The complete inline SVG markup for an icon.
     *
     * The class list is escaped before it is placed in the attribute so that
     * it can never break out of the markup.
     */
    public static function svg(string $name, string $class = ''): string
    {
        $body = self::body($name);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" '
            .'stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" '
            .'aria-hidden="true" focusable="false"'
            .($class !== '' ? ' class="'.e($class).'"' : '')
            .'>'.$body.'</svg>';
    }

    /**
     * The inner body elements of an icon.
     */
    public static function body(string $name): string
    {
        $icons = self::all();

        return $icons[$name] ?? self::fallbackBody();
    }

    /**
     * Whether an icon exists in the generated map.
     */
    public static function exists(string $name): bool
    {
        return array_key_exists($name, self::all());
    }

    /**
     * Every known icon, keyed by name.
     *
     * @return array<string, string>
     */
    public static function all(): array
    {
        if (self::$icons !== null) {
            return self::$icons;
        }

        $path = base_path('storage/app/'.self::GENERATED);

        if (! is_file($path)) {
            return self::$icons = [];
        }

        $icons = require $path;

        return self::$icons = is_array($icons) ? $icons : [];
    }

    /**
     * The body used when an icon cannot be found, so that a missing icon
     * never breaks a page.
     */
    private static function fallbackBody(): string
    {
        return '<circle cx="12" cy="12" r="9"/>';
    }
}
