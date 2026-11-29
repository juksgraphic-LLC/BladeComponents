<?php

use eftec\bladeone\BladeOne;

function renderLoader(array $data = []): string
{
    $views = __DIR__ . '/../../components';
    $cache = __DIR__ . '/../../docs/cache';

    $blade = new BladeOne($views, $cache, BladeOne::MODE_DEBUG);

    return $blade->run('jkc.feedbacks.loader', $data);
}

it('renders a hidden status spinner with the default id and label', function () {
    $html = renderLoader();

    expect($html)->toContain('id="jkc-page-loader"')
        ->toContain('role="status"')
        ->toContain('hx-preserve="true"')
        ->toContain('htmx-indicator')
        ->toContain('invisible')
        ->toContain('animate-spin')
        ->toContain('Loading')
        ->toContain('fixed right-4 top-4');
});

it('applies the size, position, label and extra classes', function () {
    $html = renderLoader([
        'id' => 'my-loader',
        'size' => 'lg',
        'position' => 'center',
        'label' => 'Please wait',
        'class' => 'htmx-request',
    ]);

    expect($html)->toContain('id="my-loader"')
        ->toContain('size-9')
        ->toContain('-translate-x-1/2')
        ->toContain('Please wait')
        ->toContain('htmx-request');
});

it('falls back to safe defaults for invalid values', function () {
    $html = renderLoader([
        'id' => '"><script>',
        'size' => 'xxl',
        'position' => 'nowhere',
    ]);

    expect($html)->not->toContain('<script>')
        ->toContain('id="script"')
        ->toContain('size-6')
        ->toContain('fixed right-4 top-4');
});

it('renders a centered blurred backdrop when overlay is enabled', function () {
    $html = renderLoader(['overlay' => true, 'position' => 'top-left']);

    expect($html)->toContain('fixed inset-0')
        ->toContain('items-center justify-center')
        ->toContain('backdrop-blur-sm')
        ->not->toContain('left-4 top-4');
});
