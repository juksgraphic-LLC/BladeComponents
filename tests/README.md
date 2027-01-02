# tests

Tests are written with [Pest](https://pestphp.com). They run in random order.

```bash
composer test                        # all the tests
vendor/bin/pest --filter=Table       # one group
composer format                      # code style (PHP CS Fixer)
```

| Folder | What it checks |
|---|---|
| `Features/` | One file per component: **renders the view** with BladeOne and reads the HTML |
| `Unit/BladeComponentsTest.php` | Paths, scripts, inline mode, `all()` |
| `Unit/Forms/` | `Textarea`: upload and output options |
| `Unit/Tables/` | Each class of `Tables` |
| `Fixtures/views/` | Small pages used by the tests |
| `ArchTest.php` | No `dd`, `dump` or `ray` left in the code |

## Rules

- A feature test has its own `renderXxx()` function with default props. Function names are global in Pest: keep them unique.
- Compiled views go to `docs/cache` (git-ignored). The folder must exist: the CI creates it.
- Call `BladeComponents::resetScripts()` before and after a test that renders a table or a filter bar.

## Not tested

- The JavaScript (`resources/js`): check it by hand in the documentation site (`composer docs`).
- The filter bar, the pager, the lists, the sidebar and the theme switch have no test file.
- `dist/` is not compared with the source.
