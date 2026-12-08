<?php

namespace StatamicMave\Fieldtypes;

use DomainException;
use Firebase\JWT\JWT;
use Statamic\Fields\Fieldtype;

class MaveFieldtype extends Fieldtype
{
    protected function configFieldItems(): array
    {
        return [
            'inline_picker' => [
                'display' => 'Inline video library',
                'instructions' => 'Show the video library inside the field. Enable this for Mave fields in Bard sets.',
                'type' => 'toggle',
                'default' => false,
            ],
        ];
    }

    public function preload()
    {
        $key = trim((string) config('mave.key'));
        $subject = trim((string) config('mave.sub'));
        $token = null;

        if ($key !== '' && $subject !== '') {
            try {
                $token = JWT::encode(['sub' => $subject, 'exp' => time() + 3600], $key, 'HS256');
            } catch (DomainException) {
                // Keep the editor available while the Mave configuration is corrected.
            }
        }

        return [
            'maveApi'    => $token,
            'maveTheme'  => config('mave.theme'),
            'maveUpload' => config('mave.upload'),
            'maveApiEndpoint' => config('mave.api_endpoint'),
            'maveCdnEndpoint' => config('mave.cdn_endpoint'),
            'maveComponentsSrc' => config('mave.components_src'),
        ];
    }

    /**
     * The blank/default value.
     *
     * @return array
     */
    public function defaultValue()
    {
        return null;
    }

    /**
     * Pre-process the data before it gets sent to the publish page.
     *
     * @param mixed $data
     * @return array|mixed
     */
    public function preProcess($data)
    {
        return $data;
    }

    /**
     * Process the data before it gets saved.
     *
     * @param mixed $data
     * @return array|mixed
     */
    public function process($data)
    {
        return $data;
    }
}
