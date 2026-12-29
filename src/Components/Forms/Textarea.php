<?php

declare(strict_types=1);

namespace Juksgraphic\BladeComponents\Components\Forms;

/**
 * Standard and Quill rich-text textarea configuration helper.
 */
class Textarea extends FormField
{
    /**
     * Default Quill Snow toolbar configuration.
     *
     * @var array<int, array<int, mixed>>
     */
    public const DEFAULT_TOOLBAR = [
        [['header' => [1, 2, 3, 4, 5, 6, false]]],
        [['font' => []]],
        ['link', 'image', 'video', 'formula'],
        ['bold', 'italic', 'underline', 'strike'],
        ['blockquote', 'code-block'],
        [['list' => 'ordered'], ['list' => 'bullet'], ['list' => 'check']],
        [['indent' => '-1'], ['indent' => '+1']],
        [['align' => []]],
        ['clean'],
    ];

    /**
     * Values the Quill editor can submit: its Delta (JSON) or HTML.
     *
     * @var array<int, string>
     */
    public const OUTPUTS = ['delta', 'html'];

    /**
     * Image types accepted by default.
     *
     * @var array<int, string>
     */
    public const DEFAULT_IMAGE_TYPES = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];

    /**
     * Default maximum image size (5 MB).
     *
     * @var int
     */
    public const DEFAULT_MAX_IMAGE_SIZE = 5 * 1024 * 1024;

    /**
     * Default configuration values.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'label' => '',
        'name' => 'content',
        'model' => 'formData',
        'required' => false,
        'useQuill' => null,
        'isSimple' => false,
        'output' => 'delta',
        'placeholder' => 'Enter your text here...',
        'rows' => 4,
        'class' => '',
        'uploadUrl' => '',
        'uploadField' => 'image',
        'maxImageSize' => self::DEFAULT_MAX_IMAGE_SIZE,
        'imageTypes' => self::DEFAULT_IMAGE_TYPES,
        'uploadHeaders' => [],
    ];

    /**
     * Create and sanitize the textarea configuration.
     *
     * @param array<string, mixed> $config Custom configuration values.
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);

        $useQuill = ($this->config['useQuill'] ?? null) === null
            ? ! ((bool) ($this->config['isSimple'] ?? false))
            : (bool) $this->config['useQuill'];

        $rows = is_numeric($this->config['rows']) ? (int) $this->config['rows'] : 4;

        $this->config['label'] = is_scalar($this->config['label']) ? (string) $this->config['label'] : '';
        $this->config['name'] = $this->sanitizeFieldName($this->config['name'], 'content');
        $this->config['model'] = $this->sanitizeModelPath($this->config['model']);
        $this->config['required'] = (bool) $this->config['required'];
        $this->config['useQuill'] = $useQuill;
        $this->config['isSimple'] = (bool) $this->config['isSimple'];
        $this->config['output'] = $this->sanitizeOutput($this->config['output']);
        $this->config['placeholder'] = is_scalar($this->config['placeholder']) ? (string) $this->config['placeholder'] : 'Enter your text here...';
        $this->config['rows'] = $rows > 0 ? $rows : 4;
        $this->config['class'] = is_scalar($this->config['class']) ? trim((string) $this->config['class']) : '';
        $this->config['uploadUrl'] = is_scalar($this->config['uploadUrl']) ? trim((string) $this->config['uploadUrl']) : '';
        $this->config['uploadField'] = $this->sanitizeFieldName($this->config['uploadField'], 'image');
        $this->config['maxImageSize'] = $this->sanitizeImageSize($this->config['maxImageSize']);
        $this->config['imageTypes'] = $this->sanitizeImageTypes($this->config['imageTypes']);
        $this->config['uploadHeaders'] = $this->sanitizeHeaders($this->config['uploadHeaders']);
    }

    /**
     * Check whether Quill editor mode is active.
     *
     * @return bool
     */
    public function usesQuill(): bool
    {
        return $this->config['useQuill'];
    }

    /**
     * Check whether the Quill editor submits HTML instead of its Delta.
     *
     * @return bool
     */
    public function outputsHtml(): bool
    {
        return $this->usesQuill() && $this->config['output'] === 'html';
    }

    /**
     * Get textarea placeholder text.
     *
     * @return string
     */
    public function placeholder(): string
    {
        return $this->config['placeholder'];
    }

    /**
     * Get row count for standard textarea mode.
     *
     * @return int
     */
    public function rows(): int
    {
        return $this->config['rows'];
    }

    /**
     * Get Quill toolbar modules configuration.
     *
     * @return array<int, array<int, mixed>>
     */
    public function toolbar(): array
    {
        return self::DEFAULT_TOOLBAR;
    }

    /**
     * Check whether images upload to a server.
     *
     * @return bool
     */
    public function uploadsImages(): bool
    {
        return $this->usesQuill() && $this->config['uploadUrl'] !== '';
    }

    /**
     * Get image upload settings for Alpine.
     *
     * @return array{url: string, field: string, maxSize: int, types: array<int, string>, headers: array<string, string>}|null
     */
    public function uploadConfig(): ?array
    {
        if (! $this->uploadsImages()) {
            return null;
        }

        return [
            'url' => $this->config['uploadUrl'],
            'field' => $this->config['uploadField'],
            'maxSize' => $this->config['maxImageSize'],
            'types' => $this->config['imageTypes'],
            'headers' => $this->config['uploadHeaders'],
        ];
    }

    /**
     * Get Alpine property access expression (`model['name']`).
     *
     * @return string
     */
    public function modelProperty(): string
    {
        return $this->model() . "['" . $this->name() . "']";
    }

    /**
     * Keep a known output, anything else is the Delta.
     *
     * @param mixed $raw Raw output name.
     *
     * @return string
     */
    private function sanitizeOutput(mixed $raw): string
    {
        $output = is_string($raw) ? strtolower(trim($raw)) : '';

        return in_array($output, self::OUTPUTS, true) ? $output : 'delta';
    }

    /**
     * Keep a positive byte limit, zero disables it.
     *
     * @param mixed $raw Raw size in bytes.
     *
     * @return int
     */
    private function sanitizeImageSize(mixed $raw): int
    {
        if ($raw === null) {
            return self::DEFAULT_MAX_IMAGE_SIZE;
        }

        return is_numeric($raw) ? max(0, (int) $raw) : self::DEFAULT_MAX_IMAGE_SIZE;
    }

    /**
     * Keep valid image MIME types only.
     *
     * @param mixed $raw Raw list or comma-separated string.
     *
     * @return array<int, string>
     */
    private function sanitizeImageTypes(mixed $raw): array
    {
        $types = is_string($raw) ? explode(',', $raw) : (is_array($raw) ? $raw : []);

        $clean = array_values(array_unique(array_filter(
            array_map(fn (mixed $type): string => is_scalar($type) ? strtolower(trim((string) $type)) : '', $types),
            fn (string $type): bool => preg_match('#^image/[a-z0-9.+-]+$#', $type) === 1
        )));

        return $clean !== [] ? $clean : self::DEFAULT_IMAGE_TYPES;
    }

    /**
     * Keep string headers with valid names.
     *
     * @param mixed $raw Raw headers map.
     *
     * @return array<string, string>
     */
    private function sanitizeHeaders(mixed $raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $headers = [];

        foreach ($raw as $name => $value) {
            if (is_string($name) && preg_match('/^[A-Za-z0-9-]+$/', $name) === 1 && is_scalar($value)) {
                $headers[$name] = (string) $value;
            }
        }

        return $headers;
    }
}
