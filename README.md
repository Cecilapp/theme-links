# _Links_ theme

_Links_ is a minimalist theme for creating link-focused pages with Cecil, powered by [Tailwind CSS](https://tailwindcss.com) and [Font Awesome](https://fontawesome.com).

**[Demo](https://demo.cecil.app/theme-links/)**

![Screenshot](./docs/screenshot.png)

## Features

- Page built from reusable blocks (content, links, social identities)
- Links as buttons with custom colors (auto contrast text), Font Awesome icons or website images (cropped to a square)
- Image and video links (full width, with rounded corners)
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

A block can be used several times, e.g. to display multiple lists of links:

```yaml
---
blocks:
  - type: content
  - type: links
    items:
      - title: <title>
        url: <url>
        color: "<#hexa_code>" # optional
        icon: <style>:<name>  # Font Awesome icon, optional (e.g. "brands:github", or "house" for a solid icon)
      - title: <title>
        url: <url>
        fallback_image: <path> # optional, image used if no image is found on the website
  - type: links
    items:
      - title: <title>
        url: <url>
        image: <path or URL>  # optional, displays an image
      - image: <path or URL>
        alt: <text>           # alternative text, used only if the link has no title
      - title: <title>
        video: <path>         # optional, displays a video
  - type: social
---
```

If a link has no `icon`, the illustration image of the linked website is used instead, cropped to a square. The image is searched in the website page, in this order: Open Graph and Twitter images, `image_src`, microdata, JSON-LD, first image of the content, then icons (`apple-touch-icon`, favicon). The result of this search is cached (see the Cecil `cache.assets.remote.ttl` option).

If no image is found, or if the website can't be fetched, the `fallback_image` is displayed instead, if set:

```yaml
      - title: <title>
        url: <url>
        fallback_image: images/my-fallback.png # path of an asset (e.g. `assets/images/my-fallback.png`) or a remote URL
```

Without `fallback_image`, the button only displays its title. `fallback_image` is ignored if the link has an `icon`.

Each links block is rendered as an `<ol class="buttons">` with a unique id (`buttons-<block index>`), and each link has the id `buttons-<block index>-<link index>`.

> If a `links` block has no `items`, the page `links` variable is used as a fallback (backward compatibility).

If the home page has no `blocks`, the default ones are displayed: `content`, `links` (from the page `links` variable) and `social`.

### Configuration

```yaml
links:
  buttons:
    color: page # use links colors (`page`, default) or CSS colors (`css`)
```

These options can be overridden per block, with `options`:

```yaml
blocks:
  - type: links
    options:
      color: css
    items: […]
```

### Front matter schema

The theme provides the [pages schema](https://cecil.app/documentation/configuration/pages/#pages-schema) of the home page (`schemas/index.yml`): Cecil validates its `blocks` (type, options and links) and `links` variables at build time, according to the `pages.validation` option, and tools like Cecil Desktop use the labels and descriptions to build an edit form.

The schema uses the `when` rule (`items` and `options` allowed only for a `links` block), which requires Cecil 9.33 or later.

The schema can be extended or overridden in the site, with a `schemas/index.yml` file or the `pages.schema.index` configuration.

## Customization

Templates only use semantic classes (`.layout`, `.header`, `.avatar`, `.site-title`, `.site-baseline`, `.content`, `.footer`, `.buttons`, `.button`, `.button-link`, `.button-icon`, `.button-favicon`, `.button-title`, `.button-media`, `.social`, `.social-icon`, `.social-<name>`, etc.): their appearance is defined in `assets/tailwind.css` and can be overridden in your own `assets/tailwind.css`.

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
