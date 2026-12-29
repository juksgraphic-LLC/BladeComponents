<?php

declare(strict_types=1);

use Juksgraphic\BladeComponents\Components\Forms\Form;
use Juksgraphic\BladeComponents\Components\Forms\Textarea;

describe('image upload defaults', function () {
    it('does not upload without an upload url', function () {
        $textarea = new Textarea(['useQuill' => true]);

        expect($textarea->uploadsImages())->toBeFalse()
            ->and($textarea->uploadConfig())->toBeNull();
    });

    it('does not upload in plain textarea mode', function () {
        $textarea = new Textarea(['useQuill' => false, 'uploadUrl' => '/upload']);

        expect($textarea->uploadsImages())->toBeFalse()
            ->and($textarea->uploadConfig())->toBeNull();
    });

    it('builds the upload config with defaults', function () {
        $textarea = new Textarea(['useQuill' => true, 'uploadUrl' => ' /admin/uploads/editor-image ']);

        expect($textarea->uploadsImages())->toBeTrue()
            ->and($textarea->uploadConfig())->toBe([
                'url' => '/admin/uploads/editor-image',
                'field' => 'image',
                'maxSize' => Textarea::DEFAULT_MAX_IMAGE_SIZE,
                'types' => Textarea::DEFAULT_IMAGE_TYPES,
                'headers' => [],
            ]);
    });

    it('falls back to defaults when options are null', function () {
        $config = (new Textarea([
            'useQuill' => true,
            'uploadUrl' => '/upload',
            'maxImageSize' => null,
            'imageTypes' => null,
            'uploadHeaders' => null,
        ]))->uploadConfig();

        expect($config['maxSize'])->toBe(Textarea::DEFAULT_MAX_IMAGE_SIZE)
            ->and($config['types'])->toBe(Textarea::DEFAULT_IMAGE_TYPES)
            ->and($config['headers'])->toBe([]);
    });
});

describe('image upload sanitizing', function () {
    it('sanitizes the upload field name', function () {
        $config = (new Textarea(['useQuill' => true, 'uploadUrl' => '/u', 'uploadField' => 'pho"to<>']))->uploadConfig();

        expect($config['field'])->toBe('photo');
    });

    it('keeps a numeric size and allows zero for no limit', function () {
        $size = fn (mixed $value): int => (new Textarea(['useQuill' => true, 'uploadUrl' => '/u', 'maxImageSize' => $value]))
            ->uploadConfig()['maxSize'];

        expect($size(2_000_000))->toBe(2_000_000)
            ->and($size('1024'))->toBe(1024)
            ->and($size(0))->toBe(0)
            ->and($size(-5))->toBe(0)
            ->and($size('big'))->toBe(Textarea::DEFAULT_MAX_IMAGE_SIZE);
    });

    it('keeps only image mime types', function () {
        $types = fn (mixed $value): array => (new Textarea(['useQuill' => true, 'uploadUrl' => '/u', 'imageTypes' => $value]))
            ->uploadConfig()['types'];

        expect($types(['IMAGE/PNG', 'image/svg+xml', 'text/html', 'image/png', '<script>']))->toBe(['image/png', 'image/svg+xml'])
            ->and($types('image/jpeg, image/webp'))->toBe(['image/jpeg', 'image/webp'])
            ->and($types(['application/pdf']))->toBe(Textarea::DEFAULT_IMAGE_TYPES);
    });

    it('keeps only headers with valid names and scalar values', function () {
        $headers = (new Textarea([
            'useQuill' => true,
            'uploadUrl' => '/u',
            'uploadHeaders' => ['X-CSRF-Token' => 'abc', 'Bad Header' => 'x', 'X-Array' => ['no'], 0 => 'numeric'],
        ]))->uploadConfig()['headers'];

        expect($headers)->toBe(['X-CSRF-Token' => 'abc']);
    });
});

describe('form integration', function () {
    it('passes upload options from a form field', function () {
        $params = (new Form(['fields' => []]))->fieldParams([
            'type' => 'textarea',
            'name' => 'content',
            'useQuill' => true,
            'uploadUrl' => '/upload',
            'uploadField' => 'file',
            'maxImageSize' => 1024,
            'imageTypes' => ['image/png'],
            'uploadHeaders' => ['X-Token' => 't'],
        ]);

        expect($params)->toMatchArray([
            'uploadUrl' => '/upload',
            'uploadField' => 'file',
            'maxImageSize' => 1024,
            'imageTypes' => ['image/png'],
            'uploadHeaders' => ['X-Token' => 't'],
        ]);
    });

    it('uses safe defaults when a form field has no upload options', function () {
        $params = (new Form(['fields' => []]))->fieldParams(['type' => 'textarea']);

        expect($params)->toMatchArray([
            'uploadUrl' => '',
            'uploadField' => 'image',
            'maxImageSize' => null,
            'imageTypes' => null,
            'uploadHeaders' => [],
        ]);
    });
});

describe('output', function () {
    it('submits the Delta unless html is asked for', function () {
        $html = fn (array $config): bool => (new Textarea(['useQuill' => true] + $config))->outputsHtml();

        expect($html([]))->toBeFalse()
            ->and($html(['output' => null]))->toBeFalse()
            ->and($html(['output' => 'markdown']))->toBeFalse()
            ->and($html(['output' => ['html']]))->toBeFalse()
            ->and($html(['output' => 'delta']))->toBeFalse()
            ->and($html(['output' => ' HTML ']))->toBeTrue();
    });

    it('ignores the output in plain textarea mode', function () {
        expect((new Textarea(['useQuill' => false, 'output' => 'html']))->outputsHtml())->toBeFalse();
    });

    it('passes the output from a form field', function () {
        $output = fn (array $field): string => (new Form(['fields' => []]))->fieldParams(['type' => 'textarea'] + $field)['output'];

        expect($output([]))->toBe('delta')
            ->and($output(['output' => 'html']))->toBe('html');
    });
});
