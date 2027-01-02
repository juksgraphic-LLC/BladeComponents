# Overlays

Windows above the page. Both need Alpine.js and are opened and closed **by event**.

| Component | View | Open | Close |
|---|---|---|---|
| `Modal` | `jkc.modals.modal` | `jkc-open-modal` | `jkc-close-modal` |
| `Offcanvas` | `jkc.overlays.offcanvas` | `jkc-open-offcanvas` | `jkc-close-offcanvas` (or `jkc-close-modal`) |

```blade
<button x-data x-on:click="$dispatch('jkc-open-modal', 'edit-order')">Edit</button>

@component('jkc.modals.modal', ['id' => 'edit-order', 'title' => 'Edit the order', 'size' => 'lg'])
    @slot('body')   <form>...</form> @endslot
    @slot('footer') <button>Save</button> @endslot
@endcomponent
```

The event detail you **send** is the id as a **string**. The detail you **receive** from
`jkc-on-open-modal`, `jkc-on-close-modal`, `jkc-on-open-offcanvas` and `jkc-on-close-offcanvas` is an **object**: `{ id }`.

## Modal props

| Prop | Default | Values |
|---|---|---|
| `id` | random | Give one: without it you cannot open the modal |
| `title` | `Modal Title` | Or a `header` slot |
| `size` | `null` | `sm`, `md`, `lg`, `xl`, `fullscreen` |
| `position` | `center` | `center`, `center-top`, `center-bottom`, `left-top`, `right-top`, `left-bottom`, `right-bottom` (and `top`, `bottom`, `top-left`...) |
| `static` | `false` | A click outside does not close it |
| `scrollable` | `false` | The body scrolls |
| `animation` | `fade` | `fade`, `fade-right`, `fade-left`, `fade-up`, `flip`, `zoom` |
| `showClose` | `true` | Close button |
| `centered` | `false` | No effect today: the modal is centered without it |
| `class`, `attrs` | `''` | `attrs` is **raw HTML** |

Slots `header`, `body`, `footer`: **raw HTML**. Without a `footer`, two default buttons (*Close*, *Save changes*) are
shown and **both only close** the modal.

## Offcanvas props

| Prop | Default | Values |
|---|---|---|
| `id` | random | Give one |
| `title` | `Offcanvas` | |
| `placement` | `start` | `start`, `end`, `top`, `bottom` |
| `size` | `null` | `sm`, `md`, `lg`, `xl`, `fullscreen` |
| `backdrop` | `true` | Dark background; a click on it closes the panel |
| `scroll` | `false` | |
| `showClose`, `class`, `attrs` | `true`, `''`, `''` | |

Slots `body` and `footer`: **raw HTML**.

## Classes

`Modal` and `Offcanvas` also give the transition classes (`dialogEnterStart()`, `enterStart()`...).
`ModalStyles` and `OffcanvasStyles` give the other classes. All depend on `Component`.
