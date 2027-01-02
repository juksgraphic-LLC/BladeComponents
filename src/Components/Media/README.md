# Media

An image carousel made with [Swiper](https://swiperjs.com). View: `jkc.media.carousel`.
Needs Alpine.js, `window.Swiper`, the Swiper CSS, and the Swiper modules you use
(`Autoplay`, `EffectFade`, `EffectCoverflow`, `EffectCards`, `EffectCreative`).

```blade
@include('jkc.media.carousel', [
    'variant'  => 'captions',
    'autoplay' => true,
    'slides'   => [
        ['img' => '/img/1.jpg', 'alt' => 'Shop', 'caption_title' => 'Our shop', 'caption_text' => 'In Paris'],
        ['img' => '/img/2.jpg', 'alt' => 'Team'],
    ],
])
```

## Props

| Prop | Default | Values |
|---|---|---|
| `id` | random | |
| `variant` | `slides-only` | `slides-only`, `controls`, `indicators`, `captions`, `crossfade`, `individual-interval`, `no-touch`, `dark`, `coverflow`, `cards`, `creative` |
| `effect` | from the variant | `slide`, `fade`, `coverflow`, `cards`, `creative` |
| `autoplay` / `autoplayDelay` | `false` / `3000` | Milliseconds |
| `loop` | `true` | |
| `height` | `h-72` | A Tailwind height class |
| `dark` | `false` | Always `true` with the `dark` variant |
| `wrapClass` | `''` | Extra classes |
| `slides` | `[]` | `img`, `alt`, `caption_title`, `caption_text`, `interval` |

## What each variant shows

| Variant | Arrows | Dots | Effect |
|---|---|---|---|
| `slides-only` | | | `slide` |
| `controls`, `no-touch`, `individual-interval` | yes | | `slide` |
| `indicators` | | yes | `slide` |
| `captions`, `dark` | yes | yes | `slide` |
| `crossfade` | | | `fade` |
| `coverflow`, `cards` | | yes | same name |
| `creative` | yes | yes | `creative` |

## Classes

| Class | Job |
|---|---|
| `Carousel` | Cleans the slides, `swiperOptions()` builds the Swiper configuration |
| `CarouselStyles` | Classes of the slides, arrows, dots and captions |

Rules:

- `interval` works only with `individual-interval`, which also turns autoplay on.
- A slide without image gets a colored background.
- Dangerous image URLs (`javascript:`, `data:`) are removed: base64 images do not work.

Depends on `Component`.
