# src

PHP source of `juksgraphic/bladecomponents`. Namespace root: `Juksgraphic\BladeComponents`.

The PHP classes never print HTML. They **validate the props** and **choose the CSS classes**; the Blade
views in [`components/`](../components/README.md) print the HTML.

```
@include('jkc.feedbacks.alert', [...])
   │
   ▼
components/jkc/feedbacks/alert.blade.php      the view
   ├─► new Alert([...])                       cleans the props, answers questions (isDismissible()...)
   └─► new AlertStyles($alert)                gives the Tailwind classes of each HTML part
```

## BladeComponents.php (the entry point)

The only class your app calls directly. All methods are static.

| Method | Returns | What it does |
|---|---|---|
| `path()` | `string` | The `components/` folder: give it to your Blade engine |
| `theme()` | `string` | The theme CSS file (`resources/theme.css`) |
| `script(string $name)` | `string` | Source of a script (`resources/js/{name}.js`), to import with Vite |
| `bundle(string $name)` | `string` | Built version of a script (`dist/{name}.js`) |
| `inline(string $name)` | `string` | Content of the built script; throws `RuntimeException` when the file is missing |
| `shouldInline(string $name)` | `bool` | `true` the first time only: the view must print the script. **Changes state** |
| `useBundledScripts(bool $bundled = true)` | `void` | Call it at boot when Vite loads the scripts: views stop printing them |
| `resetScripts()` | `void` | Forgets everything, `useBundledScripts()` included |
| `all()` | `list<string>` | Names of the public components (file names, without folder) |

Script names: `jkc-table` and `jkc-filters`.

## Two ways to load the scripts

| Mode | When | What to do |
|---|---|---|
| **Inline** (default) | No bundler | Nothing: the first table or filter bar prints its `<script>` |
| **Bundled** | Vite or another bundler | Import the two files of `resources/js/`, then call `BladeComponents::useBundledScripts()` |

Rules:

- The list of printed scripts is **static**: it lives as long as the PHP process. With PHP-FPM that is one request.
  In a long-running process (Octane, Swoole, queue worker) call `resetScripts()` at the start of each
  request, then `useBundledScripts()` again if you use a bundler.
- In inline mode, a page part loaded later by htmx prints the script again. The scripts protect themselves
  (`window.JkcTable`, `window.filterBar`).

| Folder | Job |
|---|---|
| [`Components/`](Components/README.md) | One folder per component family, and the `Component` base class |

## Dependency rule

`BladeComponents` depends on nothing. Components may use it (`TableColumn` does), never the reverse.
See `architecture.docx` at the project root for the full class map.
