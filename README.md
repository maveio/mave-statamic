<a href="https://mave.io">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/images/mave-logo-white.svg">
    <img src="docs/images/mave-logo.svg" alt="Mave" width="183">
  </picture>
</a>

# Mave for Statamic

### Choose Mave videos where you write

Browse and embed Mave videos in the Statamic 5 and 6 Control Panel. Add the
library to Bard or use a standalone **Mave Video** field in your blueprint.

[Installation](#installation) · [Use with Bard](#use-mave-video-in-bard) ·
[Statamic Marketplace](https://statamic.com/addons/mave/maveio)

## From library to entry

- **Browse** folders, videos, and audio in the editor's light or dark color mode.
- **Select** a video and see its player in the same Bard set or field.
- **Upload** from the editor when uploads are enabled for the site.

[![The Mave video library open inside a Bard set in Statamic.](docs/images/statamic-bard-library.png)](docs/images/statamic-bard-library.png)

The screenshot uses [Mave demo footage](https://github.com/maveio/mave-drupal/blob/main/THIRD_PARTY_NOTICES.md).

## Installation

Run the following command from your project root:

```bash
composer require maveio/statamic-mave
```

Set the complete API key copied from Mave and your space or collection ID in your site's `.env` file:

```bash
MAVE_KEY=
MAVE_SUB=
MAVE_THEME=
MAVE_UPLOAD=false
```

For a self-hosted Mave installation, set `MAVE_API_ENDPOINT` to its API base URL
including `/api/v1`, `MAVE_COMPONENTS_SRC` to its configured Components bundle,
and `MAVE_CDN_ENDPOINT` to its public CDN base (for example
`'https://cdn.example.com/space-${this.spaceId}'`).

## Use a standalone field

Add a **Mave Video** field to your blueprint. With `mave_field` as the field
handle, add the following to your Antlers template:

```html
<script type="module">
  import { Player } from "//cdn.video-dns.com/npm/@maveio/components/+esm";
</script>
<mave-player embed="{{ mave_field }}"></mave-player>
```

## Use Mave Video in Bard

The Mave field can also be added to a Bard set. In the blueprint for your
content editor, add a set named `mave_video` to the Bard field and put a Mave
field with handle `video` inside it. Enable **Inline video library** on that
field. Editors can insert the set between paragraphs and choose a video there.
The selected player appears in the set and editors can change it from there.

Both the inline library and the standalone picker follow the Control Panel
color mode and use Previous and Next to browse the library.

Load the Components module as shown above, then render the video set in your
Antlers template. This example uses `body` as the Bard field handle.

```antlers
{{ body }}
  {{ if type == "text" }}
    {{ text }}
  {{ elseif type == "mave_video" && video }}
    <mave-player embed="{{ video | entities }}"></mave-player>
  {{ /if }}
{{ /body }}
```

## Development

Build the control-panel assets for both Statamic versions with Node.js 22.13 or later. The included Composer lockfile installs Statamic 6, which provides the Vue 3 build tooling.

```sh
composer install
npm ci
npm run build
```

Use `npm run dev` for Statamic 6 and `npm run dev:statamic5` for Statamic 5.

## Releases

Build both Control Panel bundles and include them in the release commit. Tag
the reviewed commit on `main`, then check the version on
[Packagist](https://packagist.org/packages/maveio/statamic-mave) and in the
[Statamic Marketplace](https://statamic.com/addons/mave/maveio). Enable the
[Packagist GitHub integration](https://packagist.org/about#how-to-update-packages)
for automatic tag imports, or use **Update** on the Packagist package page.

## License

[MIT](LICENSE.md). Based on [statamic-iconify](https://github.com/eminos/statamic-iconify).
