# Theme

The dark / light switch. View: `jkc.switches.theme`. Needs Alpine.js.

```blade
<div x-data x-on:jkc-theme-change.window="document.documentElement.classList.toggle('dark', $event.detail.isDark)">
    @include('jkc.switches.theme', ['storageKey' => 'theme-dark'])
</div>
```

The switch **only sends events**: your page adds or removes the `dark` class.

## Props

| Prop | Default | What it does |
|---|---|---|
| `id` | `null` | |
| `size` | `md` | `sm`, `md`, `lg` |
| `initialDark` | `false` | First state |
| `storageKey` | `null` | Saves the choice in `localStorage`. Needs the Alpine **persist** plugin |
| `label` | `Toggle dark mode` | For screen readers |
| `class`, `attrs` | `''` | `attrs` is **raw HTML** |

## Events

| Event | Detail |
|---|---|
| `jkc-theme-change` | `{ isDark, theme }` on each click |
| `jkc-theme-dark` / `jkc-theme-light` | Same detail, one or the other |

Every switch listens to `jkc-theme-change`, so several switches stay in step.
No event is sent when the page loads: read the saved value yourself to avoid a flash of the wrong theme.

## Classes

| Class | Job |
|---|---|
| `ThemeSwitch` | Cleans the props, holds the sun and moon icons |
| `ThemeSwitchStyles` | Classes of the track, the knob and the icons |

Depends on `Component`.
