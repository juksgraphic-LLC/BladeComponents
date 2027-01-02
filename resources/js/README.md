# js

Alpine.js components of the two big widgets. The others keep their small Alpine code in the Blade view.

| Entry | Registers | Folder |
|---|---|---|
| `jkc-table.js` | `jkcTable`, `jkcTableFilter`, `jkcTablePerPage`, `jkcTableBody`, `jkcTablePagination` | [`tables/`](tables/README.md) |
| `jkc-filters.js` | `filterBar`, `filterSelect`, `filterPager` | [`filters/`](filters/README.md) |

## Use them with Vite

```js
import "../../vendor/juksgraphic/bladecomponents/resources/js/jkc-table.js";
import "../../vendor/juksgraphic/bladecomponents/resources/js/jkc-filters.js";
// then, and only then:
Alpine.start();
```

and in PHP, at boot: `BladeComponents::useBundledScripts();`

Both files wait for `alpine:init` when Alpine is not there yet, and do nothing when loaded twice.

## Build `dist/`

Without a bundler, the views print `dist/*.js`. After **any** change in this folder:

```bash
npm run build:table       # dist/jkc-table.js
npm run build:filter      # dist/jkc-filters.js
```

Commit `dist/` with the source. No test compares them: if you forget, apps without a bundler keep the old code.

## Rules

- No dependency: only the browser and Alpine.
- Functions without state go in small files (`helpers.js`, `query.js`...), Alpine objects only connect them.
