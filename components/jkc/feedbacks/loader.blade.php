@php
    use Juksgraphic\BladeComponents\Components\Feedbacks\Loader;
    use Juksgraphic\BladeComponents\Components\Feedbacks\LoaderStyles;

    $loader = new Loader([
        'id'       => $id ?? 'jkc-page-loader',
        'size'     => $size ?? 'md',
        'position' => $position ?? 'top-right',
        'label'    => $label ?? 'Loading…',
        'overlay'  => $overlay ?? false,
        'class'    => $class ?? '',
        'attrs'    => $attrs ?? '',
    ]);

    $styles = new LoaderStyles($loader);
@endphp

{{-- hx-preserve keeps this same node across boosted swaps, so htmx removes htmx-request from it when the request ends --}}
<div id="{{ $loader->id() }}" role="status" hx-preserve="true" class="{{ $styles->wrapper() }}" {!! $loader->attrs() !!}>
    <span class="{{ $styles->spinner() }}" aria-hidden="true"></span>
    <span class="sr-only">{{ $loader->label() }}</span>
</div>
