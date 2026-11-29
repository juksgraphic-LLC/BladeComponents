<?php

declare(strict_types=1);

namespace Juksgraphic\BladeComponents\Components\Feedbacks;

/**
 * Tailwind classes for the loader wrapper and its spinner.
 */
class LoaderStyles
{
    /**
     * Wrapper placement classes by position.
     *
     * @var array<string, string>
     */
    private const POSITION_MAP = [
        'top-right' => 'fixed right-4 top-4 z-[9999]',
        'top-left' => 'fixed left-4 top-4 z-[9999]',
        'bottom-right' => 'fixed bottom-4 right-4 z-[9999]',
        'bottom-left' => 'fixed bottom-4 left-4 z-[9999]',
        'center' => 'fixed left-1/2 top-1/2 z-[9999] -translate-x-1/2 -translate-y-1/2',
        'inline' => 'inline-flex',
    ];

    /**
     * Full-screen backdrop: centers the spinner, blurs the page and blocks clicks while visible.
     * z-10 keeps it under sticky headers and sidebars (z-20 and up) so they stay usable.
     *
     * @var string
     */
    private const OVERLAY = 'fixed inset-0 z-10 flex items-center justify-center bg-surface/40 backdrop-blur-sm '
        . 'dark:bg-surface-dark/40 [&.htmx-request]:pointer-events-auto [.htmx-request_&]:pointer-events-auto';

    /**
     * Spinner dimension classes by size.
     *
     * @var array<string, string>
     */
    private const SIZE_MAP = [
        'sm' => 'size-4 border-2',
        'md' => 'size-6 border-[3px]',
        'lg' => 'size-9 border-4',
    ];

    /**
     * Create the styles helper.
     *
     * @param Loader $loader Loader instance to style.
     */
    public function __construct(private Loader $loader)
    {
    }

    /**
     * Wrapper classes: hidden by default, visible while htmx marks it with `htmx-request`
     * (on the loader itself or on one of its ancestors).
     */
    public function wrapper(): string
    {
        $classes = 'htmx-indicator pointer-events-none invisible opacity-0 transition-opacity duration-200 '
            . '[&.htmx-request]:visible [&.htmx-request]:opacity-100 '
            . '[.htmx-request_&]:visible [.htmx-request_&]:opacity-100 '
            . ($this->loader->overlay() ? self::OVERLAY : self::POSITION_MAP[$this->loader->position()]);

        if ($this->loader->extraClass() !== '') {
            $classes .= ' ' . $this->loader->extraClass();
        }

        return $classes;
    }

    /**
     * Spinning ring classes.
     */
    public function spinner(): string
    {
        return 'block animate-spin rounded-full border-primary/20 border-t-primary motion-reduce:animate-[spin_1.5s_linear_infinite] '
            . 'dark:border-primary-dark/20 dark:border-t-primary-dark '
            . self::SIZE_MAP[$this->loader->size()];
    }
}
