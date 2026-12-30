# Rahco Service Status Block

A small dynamic Gutenberg block that shows a service status card
(operational / degraded / down) with an optional message and a
last-updated line.

It is a code sample by Seyed Mahdi Hosseini, written to show block
editor work alongside the API connector sample. It is not client work.

## Why dynamic?

`save()` returns `null` and the front-end markup comes from
`build/render.php` on every request. Editors place the card once and
the status stays current: in production the render callback is where a
cached remote API response would decide the status, instead of the
value being frozen into post content at save time.

## What it shows

- `block.json` metadata (apiVersion 3) with typed attributes, an enum
  status, and color/spacing/alignment supports
- Editor UI with `InspectorControls`: text, select and toggle controls
  bound to attributes
- Server-side rendering with `get_block_wrapper_attributes()`, escaped
  output, and translation-ready strings
- Front-end and editor styles, with status colors that do not rely on
  color alone (the status label is always printed as text)

## No build step

The editor script uses the `wp.*` globals and ships with a hand-written
`index.asset.php`, so the sample runs as-is. In a production plugin the
same structure would be produced by `@wordpress/scripts` from a `src/`
entry point.

## Install

Copy the `rahco-service-status-block` folder into
`wp-content/plugins/`, activate it, then add the **Service Status**
block to any post or page.

Requires WordPress 6.1+ and PHP 7.4+.
