# Feedbacks

Messages for the user.

| Component | View | Use it for |
|---|---|---|
| `Alert` | `jkc.feedbacks.alert` | A message inside the page |
| `Notification` | `jkc.feedbacks.notification` | The **stack** of pop-up messages, one per layout, filled by events |
| `Toast` | `jkc.feedbacks.toast` | One pop-up message printed by PHP |
| `Loader` | `jkc.feedbacks.loader` | A spinner shown during htmx requests |

## Alert

```blade
@include('jkc.feedbacks.alert', ['type' => 'success', 'title' => 'Saved', 'message' => 'The order is saved.', 'dismissible' => true])
```

| Prop | Default | Values |
|---|---|---|
| `type` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `light`, `dark` |
| `style` | `default` | `default`, `borderless`, `outline`, `left-border`, `top-border`, `solid`, `label-icon`, `label-icon-arrow`, `rounded-label` |
| `title` / `message` | `null` / `''` | `message` is **raw HTML** |
| `icon` | `false` | `true` = icon of the type, or an SVG string. Always shown with the `label` styles |
| `link` / `linkText` | `null` / `Learn more` | `javascript:`, `data:` and `vbscript:` links are removed |
| `dismissible` / `closeLabel` | `false` / `Close` | Close button |
| `live` | `false` | Starts hidden, shown by the `jkc-alert` event |
| `id`, `class`, `attrs` | | `attrs` is **raw HTML** |

Alpine.js is needed only with `live` or `dismissible`.

## Notification

Put it **once** in the layout, then send events from anywhere:

```blade
@include('jkc.feedbacks.notification', ['position' => 'top-right'])
```

```js
window.dispatchEvent(new CustomEvent('jkc-notify', { detail: { variant: 'success', title: 'Saved', message: 'Done.' } }))
```

From the server with htmx, send the header `HX-Trigger: {"jkc-notify": {"variant": "success", "message": "Done."}}`.

`variant` of an event: `info` (also `default`, `primary`), `success`, `warning`, `danger` (also `error`), or
`message` with `sender: { name, avatar }`. Any other value shows **nothing**.

| Prop | Default | Values |
|---|---|---|
| `id` | `global-notifications` | |
| `position` | `top-right` | `top-left`, `top-center`, `top-right`, `bottom-left`, `bottom-center`, `bottom-right` |
| `max` | `20` | The oldest are removed above this number |
| `displayDuration` | `8000` | Milliseconds; `0` = stays until closed. The mouse over it pauses the timer |
| `leaveDuration` | `400` | Length of the exit animation |
| `soundEffect` / `soundUrl` | `false` / a Cloudinary URL | Use your own file to avoid an external request |

## Toast

| Prop | Default | Values |
|---|---|---|
| `id` | random | Needed to open a `live` toast |
| `variant` | `info` | `default`, `info`, `success`, `warning`, `danger`, `message` |
| `type` | `default` | `default`, `translucent`, `bordered`, `message` |
| `title`, `message`, `time` | sample texts | `message` is **raw HTML** |
| `senderName`, `senderAvatar` | `null` | For a `message` toast |
| `dismissible` / `duration` | `true` / `null` | `duration` in milliseconds closes it alone |
| `live` | `false` | Starts hidden, opened by event |
| `translucent`, `stacked` | `false` | |

## Loader

```blade
@include('jkc.feedbacks.loader', ['position' => 'center'])
<body hx-indicator="#jkc-page-loader">
```

| Prop | Default | Values |
|---|---|---|
| `id` | `jkc-page-loader` | The value of `hx-indicator` |
| `size` | `md` | `sm`, `md`, `lg` |
| `position` | `top-right` | `top-right`, `top-left`, `bottom-right`, `bottom-left`, `center`, `inline` |
| `overlay` | `false` | Covers the page and blocks clicks; replaces `position` |
| `label` | `Loading…` | For screen readers |

It uses `hx-preserve`, so the same element survives boosted page changes.

## Events

| Event | Sent by | Detail |
|---|---|---|
| `jkc-alert` | you | `{ id }` (any, when the alert has no id): shows a `live` alert |
| `jkc-alert-close` | Alert | `{ id }` |
| `jkc-notify` | you | `{ variant, title, message, sender }`, `{ notify: {...} }` or a string |
| `jkc-toast-show` | you | `{ type, message, description }`: also goes to the notification stack |
| `jkc-toast-position` | you | `{ position }`: moves the stack |
| `jkc-on-notify`, `jkc-on-toast-show` | Notification | `{ notification }` |
| `jkc-open-toast`, `jkc-close-toast` | you | the toast id **as a string** |
| `jkc-on-toast-close` | Toast | `{ id }` |

`jkc-toast-show` is read by `Notification`, **not** by `Toast`.

## Classes

Each config class (`Alert`, `Notification`, `Toast`, `Loader`) has its `…Styles` class. `NotificationStyles` takes no argument.

Depends on `Component`.
