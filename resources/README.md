# resources

Sources for the browser.

| Path | What it is |
|---|---|
| `theme.css` | Colors, fonts and radius for Tailwind CSS 4 |
| [`js/`](js/README.md) | Alpine components of the table and the filters |

## theme.css

```css
@import "tailwindcss";
@import "../../vendor/juksgraphic/bladecomponents/resources/theme.css";

/* Tailwind must read the package, or the component classes are missing */
@source "../../vendor/juksgraphic/bladecomponents";

/* Your brand, after the import */
@theme { --color-primary: #2563eb; --color-primary-dark: #60a5fa; --radius-radius: 0.5rem; }
```

| Variables | Used for |
|---|---|
| `--color-brand-50` to `-950` | The green palette behind `primary` and `secondary` |
| `--color-surface`, `-surface-alt`, `-on-surface`, `-on-surface-strong` | Backgrounds and texts |
| `--color-primary`, `-on-primary`, `-secondary`, `-on-secondary` | Brand and the text on it |
| `--color-outline`, `-outline-strong` | Borders |
| `--color-info`, `-success`, `-warning`, `-danger` and their `-on-` | States, same in light and dark |
| `--font-title`, `--font-paragraph`, `--radius-radius` | Fonts and rounded corners |

Each surface, brand and outline color has a dark version (`--color-surface-dark`, `--color-primary-dark`...).
Dark mode is the `dark` **class** on a parent, not the system setting. The `Google Sans` font is not included.
