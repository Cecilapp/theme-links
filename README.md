# _Links_ theme

_Links_ is a minimalist theme for creating link-focused pages with Cecil, powered by [Tailwind CSS](https://tailwindcss.com) and [Font Awesome](https://fontawesome.com).

**[Demo](https://demo.cecil.app/theme-links/)**

![Screenshot](./docs/screenshot.png)

## Features

- Page built from reusable blocks (content, links, social identities)
- Links as buttons with custom colors (auto contrast text) and a thumbnail: website image, Font Awesome icon or image
- Thumbnail on the left of the title, or above it in large (featured links)
- Video links (video files or YouTube videos), displayed as featured cards
- Light/dark color scheme, following the system preference, with a toggle button
- Native share button (when supported by the browser)
- Accessible: semantic markup, keyboard focus, reduced motion support
- Customizable with Tailwind CSS semantic classes
- English and French translations
- Front matter schema of the home page, validated by Cecil

## Installation

```bash
composer require cecil/theme-links
```

> Or [download the latest archive](https://github.com/Cecilapp/theme-links/releases/latest/) and uncompress its content in `themes/links`.

## Usage

Add `links` in the `theme` section of the configuration:

```yaml
theme:
  - links
```

### Blocks

The home page is built from the `blocks` array of its _front matter_, each block being rendered by the template `layouts/blocks/<type>.html.twig`:

- `content`: page content (Markdown body)
- `links`: list of links, defined in the block `items`
- `social`: social identities (from `social` configuration)

Only a `links` block accepts `items` and `options`.

> **Upgrade from 3.x:** the type of a block was defined by its `name` key, replace it by `type` (e.g. `name: links` → `type: links`).

> **Upgrade from 3.x:** the page `links` variable is no longer supported, move the links to the `items` of a `links` block.

A block can be used several times, e.g. to display multiple lists of links:

```yaml
---
blocks:
  - type: content
  - type: links
    items:
      - title: <title>
        url: <url>
        color: "<#hexa_code>"    # optional
        thumbnail:               # optional (image of the website by default)
          type: icon             # auto, icon, image or none
          value: <style>:<name>  # e.g. "brands:github", or "house" for a solid icon
      - title: <title>
        url: <url>
  - type: links
    options:
      display: featured          # large thumbnails, above the titles
    items:
      - title: <title>
        url: <url>
        thumbnail:
          type: image
          value: <path or URL>
      - thumbnail:
          type: image
          value: <path or URL>
        alt: <text>              # alternative text, used only if the link has no title
      - title: <title>
        video: <path or URL>     # optional, displays a video file or a YouTube video (featured card)
  - type: social
---
```

#### Thumbnail

The `thumbnail` of a link is defined by its `type` (required) and its `value`:

| `type` | Thumbnail | `value` |
|--------|-----------|---------|
| `auto` (default) | Illustration image of the linked website | Fallback image (optional): path of an asset (e.g. `images/my-fallback.png` for `assets/images/my-fallback.png`) or a remote URL |
| `icon` | Font Awesome icon | `<style>:<name>` (e.g. `brands:github`), or `<name>` for a solid icon |
| `image` | Image | Path of an asset or a remote URL |
| `none` | No thumbnail | — |

Without `thumbnail`, the image of the linked website is used (`auto`). This image is searched in the website page, in this order: Open Graph and Twitter images, `image_src`, microdata, JSON-LD, first image of the content, then icons (`apple-touch-icon`, favicon). The result of this search is cached (see the Cecil `cache.assets.remote.ttl` option). If no image is found, or if the website can't be fetched, the fallback image (`value`) is displayed instead, if set, otherwise the button only displays its title:

```yaml
      - title: <title>
        url: <url>
        thumbnail:
          type: auto
          value: images/my-fallback.png
```

#### Display

The `display` of a link defines where its thumbnail is displayed:

- `classic` (default): on the left of the title, small (cropped to a square)
- `featured`: above the title, in large (full button width)

It can be set per link (`display: featured`), or for all the links of a block or of the site (see [Configuration](#configuration)).

#### Video

A link with a `video` is always displayed as a featured card: the video above the title, which is the link (the card itself is not, as the video controls are interactive). The `video` is a video file (path of an asset or remote URL), or a YouTube video URL (`youtube.com/watch?v=…`, `youtu.be/…`, `youtube.com/shorts/…`, etc.), embedded with the YouTube player (from `youtube-nocookie.com`, loaded lazily):

```yaml
      - title: <title>
        url: https://www.youtube.com/watch?v=<id>
        video: https://www.youtube.com/watch?v=<id>
```

> **Upgrade from 4.x:** `icon`, `image` and `fallback_image` are replaced by `thumbnail` (and `display`):
>
> - `icon: <style>:<name>` → `thumbnail: {type: icon, value: <style>:<name>}`
> - `fallback_image: <path>` → `thumbnail: {type: auto, value: <path>}`
> - `image: <path>` → `thumbnail: {type: image, value: <path>}` and `display: featured` (the image is now displayed inside the button, with its color)
>
> The old keys are not rejected by the front matter schema, but ignored: a link with `icon` or `image` displays the image of the linked website instead.
>
> CSS classes: `.button-favicon` is renamed `.button-thumbnail`, and `.button-media` is removed: image and video links are `.button-featured` cards (e.g. `.button-media img` → `.button-featured .button-thumbnail img`), a video link being also a `.button-video`. If your site compiles its own CSS (an `assets/tailwind.css` importing the theme one), update your custom styles, then rebuild it: an outdated `styles.css` lacks the new classes (thumbnails not resized, featured titles on the right of the image).

Each links block is rendered as an `<ol class="buttons">` with a unique id (`buttons-<block index>`), and each link has the id `buttons-<block index>-<link index>`.

If the home page has no `blocks`, the default ones are displayed: `content` and `social`.

### Configuration

```yaml
links:
  buttons:
    color: page      # use links colors (`page`, default) or CSS colors (`css`)
    display: classic # thumbnail on the left of the title (`classic`, default) or above it, in large (`featured`)
```

These options can be overridden per block, with `options`:

```yaml
blocks:
  - type: links
    options:
      color: css
      display: featured
    items: […]
```

The `display` option can also be overridden per link.

### Front matter schema

The theme provides the [pages schema](https://cecil.app/documentation/configuration/pages/#pages-schema) of the home page (`schemas/index.yml`): Cecil validates its `blocks` variable (type, options and links) at build time, according to the `pages.validation` option, and tools like Cecil Desktop use the labels and descriptions to build an edit form.

The schema uses the `when` rule (`items` and `options` allowed only for a `links` block), which requires Cecil 9.33 or later.

The schema can be extended or overridden in the site, with a `schemas/index.yml` file or the `pages.schema.index` configuration.

## Customization

Templates only use semantic classes (`.layout`, `.header`, `.avatar`, `.site-title`, `.site-baseline`, `.content`, `.footer`, `.buttons`, `.button`, `.button-link`, `.button-featured`, `.button-icon`, `.button-thumbnail`, `.button-title`, `.button-video`, `.social`, `.social-icon`, `.social-<name>`, etc.): their appearance is defined in `assets/tailwind.css` and can be overridden in your own `assets/tailwind.css`.

## Development

### Install `tailwind-builder`

```bash
composer require aligny/tailwind-builder
```

### Rebuild CSS

```bash
vendor/bin/tailwind-builder assets/tailwind.css --minify
```

### Demo site

The `demo/` directory contains a demo website using the theme under development:

```bash
composer install
php demo/link.php
php cecil.phar serve demo
```

`demo/link.php` links the repository as `demo/themes/links`, and the Font Awesome theme as `demo/themes/fontawesome`.

## License

 _Links_ theme is a free software distributed under the terms of the MIT license.

© [Arnaud Ligny](https://arnaudligny.fr)
