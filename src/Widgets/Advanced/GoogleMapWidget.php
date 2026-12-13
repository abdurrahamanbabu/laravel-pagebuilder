<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class GoogleMapWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'google-map';
    }

    public function getTitle(): string
    {
        return 'Google Map';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'geo-alt';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'address' => 'New York, NY',
            'zoom'    => 14,
            'height'  => 400,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'address',
                'label'   => 'Address or place',
                'type'    => 'text',
                'default' => 'New York, NY',
            ],
            [
                'name'    => 'zoom',
                'label'   => 'Zoom',
                'type'    => 'number',
                'default' => 14,
            ],
            [
                'name'    => 'height',
                'label'   => 'Height',
                'type'    => 'number',
                'default' => 400,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.address' => ['nullable', 'string', 'max:500'],
            'content.zoom'    => ['nullable', 'integer', 'min:1', 'max:21'],
            'content.height'  => ['nullable', 'integer', 'min:100', 'max:1000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $address = trim((string) ($content['address'] ?? ''));
        $zoom    = max(1, min(21, (int) ($content['zoom'] ?? 14)));
        $height  = max(100, min(1000, (int) ($content['height'] ?? 400)));

        if ($address === '') {
            $map = '<div class="pb-map-placeholder">Set an address to show the map</div>';
        } else {
            // Use Google Maps Embed API (no key required for basic place query in iframe)
            $src = 'https://maps.google.com/maps?q=' . rawurlencode($address) . '&z=' . $zoom . '&output=embed';
            $map = sprintf(
                '<iframe src="%s" width="100%%" height="%d" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>',
                e($src),
                $height
            );
        }

        return sprintf(
            '<div %s><div class="pb-google-map">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $map
        );
    }
}
