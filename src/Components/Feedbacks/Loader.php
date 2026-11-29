<?php

declare(strict_types=1);

namespace Juksgraphic\BladeComponents\Components\Feedbacks;

use Juksgraphic\BladeComponents\Components\Component;

/**
 * Spinner shown while htmx requests are running (page loader).
 *
 * The element is hidden until htmx adds the `htmx-request` class to it,
 * which happens when it is targeted by `hx-indicator`.
 */
class Loader extends Component
{
    /**
     * Supported spinner sizes.
     *
     * @var array<int, string>
     */
    public const SIZES = ['sm', 'md', 'lg'];

    /**
     * Supported screen positions.
     *
     * @var array<int, string>
     */
    public const POSITIONS = ['top-right', 'top-left', 'bottom-right', 'bottom-left', 'center', 'inline'];

    /**
     * Default configuration values.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'id' => 'jkc-page-loader',
        'size' => 'md',
        'position' => 'top-right',
        'label' => 'Loading…',
        'overlay' => false,
        'class' => '',
        'attrs' => '',
    ];

    /**
     * Create and sanitize the loader configuration.
     *
     * @param array<string, mixed> $config Custom configuration values.
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);

        $id = is_scalar($this->config['id']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string) $this->config['id']) : '';

        $this->config['id'] = $id !== null && $id !== '' ? $id : 'jkc-page-loader';
        $this->config['size'] = $this->pick($this->config['size'], self::SIZES, 'md');
        $this->config['position'] = $this->pick($this->config['position'], self::POSITIONS, 'top-right');
        $this->config['label'] = is_scalar($this->config['label']) && (string) $this->config['label'] !== ''
            ? (string) $this->config['label']
            : 'Loading…';
        $this->config['overlay'] = (bool) $this->config['overlay'];
        $this->config['class'] = is_scalar($this->config['class']) ? trim((string) $this->config['class']) : '';
        $this->config['attrs'] = is_scalar($this->config['attrs']) ? trim((string) $this->config['attrs']) : '';
    }

    /**
     * Get the HTML identifier (target it with hx-indicator="#id").
     */
    public function id(): string
    {
        return $this->config['id'];
    }

    /**
     * Get the spinner size key.
     */
    public function size(): string
    {
        return $this->config['size'];
    }

    /**
     * Get the screen position key.
     */
    public function position(): string
    {
        return $this->config['position'];
    }

    /**
     * Get the accessible label.
     */
    public function label(): string
    {
        return $this->config['label'];
    }

    /**
     * Check whether the spinner is centered on a full-screen blurred backdrop.
     */
    public function overlay(): bool
    {
        return $this->config['overlay'];
    }

    /**
     * Get extra CSS classes.
     */
    public function extraClass(): string
    {
        return $this->config['class'];
    }

    /**
     * Get extra HTML attributes (trusted string).
     */
    public function attrs(): string
    {
        return $this->config['attrs'];
    }

    /**
     * Return the value when it is allowed, the fallback otherwise.
     *
     * @param mixed              $value    Raw input.
     * @param array<int, string> $allowed  Allowed values.
     * @param string             $fallback Default value.
     */
    private function pick(mixed $value, array $allowed, string $fallback): string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : $fallback;
    }
}
