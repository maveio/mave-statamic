# Statamic Mave

A Statamic plugin for mave.io.

Supports Statamic 5 and 6.

Based on [statamic-iconify](https://github.com/eminos/statamic-iconify)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## How to Install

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

Add the following to your Antlers template:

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
