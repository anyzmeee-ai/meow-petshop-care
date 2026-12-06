---
name: lucide-icons
description: Guidelines and reference for using Lucide Icons in Laravel Blade views with the client-side Lucide package and data-lucide attributes.
---

# Lucide Icons in Laravel Blade

This project uses the official `lucide` package bundled via Vite in `resources/js/app.js`.

## How to Use Icons in Blade Views

Use the `<i>` or `<span>` tag with the `data-lucide` attribute:

```blade
<!-- Basic usage with Tailwind size and color classes -->
<i data-lucide="paw-print" class="w-5 h-5 text-amber-500"></i>
<i data-lucide="calendar" class="w-4 h-4 text-stone-600"></i>
<i data-lucide="shopping-bag" class="w-6 h-6 text-emerald-600"></i>
<i data-lucide="phone" class="w-4 h-4 text-emerald-500"></i>
```

## Icon Naming Convention

- Always use lowercase **kebab-case** for icon names in `data-lucide`:
  - `paw-print`
  - `calendar-check`
  - `clock`
  - `map-pin`
  - `sparkles`
  - `scissors`
  - `hotel`
  - `search`
  - `check-circle-2`
  - `message-circle`
  - `arrow-right`
  - `shield-check`
  - `truck`

## Dynamic Content Re-rendering

If you dynamically add HTML containing `data-lucide` attributes via JavaScript:

```javascript
window.createLucideIcons();
```

This will scan the DOM and replace all newly added `data-lucide` elements with inline SVG icons.
