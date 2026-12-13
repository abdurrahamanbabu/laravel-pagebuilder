<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class VideoWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'video';
    }

    public function getTitle(): string
    {
        return 'Video';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'play-circle';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'url'         => '',
            'aspect'      => '16:9',
            'autoplay'    => false,
            'mute'        => false,
            'loop'        => false,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'url',
                'label'   => 'Video URL (YouTube / Vimeo / MP4)',
                'type'    => 'url',
                'default' => '',
            ],
            [
                'name'    => 'aspect',
                'label'   => 'Aspect Ratio',
                'type'    => 'select',
                'default' => '16:9',
                'options' => [
                    ['value' => '16:9', 'label' => '16:9'],
                    ['value' => '4:3', 'label' => '4:3'],
                    ['value' => '1:1', 'label' => '1:1'],
                    ['value' => '9:16', 'label' => '9:16'],
                ],
            ],
            [
                'name'    => 'autoplay',
                'label'   => 'Autoplay',
                'type'    => 'toggle',
                'default' => false,
            ],
            [
                'name'    => 'mute',
                'label'   => 'Mute',
                'type'    => 'toggle',
                'default' => false,
            ],
            [
                'name'    => 'loop',
                'label'   => 'Loop',
                'type'    => 'toggle',
                'default' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.url'      => ['nullable', 'string', 'max:1000'],
            'content.aspect'   => ['nullable', 'in:16:9,4:3,1:1,9:16'],
            'content.autoplay' => ['nullable', 'boolean'],
            'content.mute'     => ['nullable', 'boolean'],
            'content.loop'     => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $url     = trim((string) ($content['url'] ?? ''));
        $aspect  = $content['aspect'] ?? '16:9';

        $paddingMap = [
            '16:9' => '56.25%',
            '4:3'  => '75%',
            '1:1'  => '100%',
            '9:16' => '177.78%',
        ];
        $padding = $paddingMap[$aspect] ?? '56.25%';

        if ($url === '') {
            $embed = '<div class="pb-video-placeholder">No video URL set</div>';
        } elseif ($this->isYouTube($url)) {
            $id = $this->youtubeId($url);
            $params = http_build_query(array_filter([
                'autoplay' => ! empty($content['autoplay']) ? 1 : null,
                'mute'     => ! empty($content['mute']) ? 1 : null,
                'loop'     => ! empty($content['loop']) ? 1 : null,
                'rel'      => 0,
            ]));
            $embed = sprintf(
                '<iframe src="https://www.youtube.com/embed/%s?%s" frameborder="0" allowfullscreen loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>',
                e($id),
                e($params)
            );
        } elseif ($this->isVimeo($url)) {
            $id = $this->vimeoId($url);
            $embed = sprintf(
                '<iframe src="https://player.vimeo.com/video/%s" frameborder="0" allowfullscreen loading="lazy"></iframe>',
                e($id)
            );
        } elseif (preg_match('/\.(mp4|webm|ogg)(\?|$)/i', $url)) {
            $safe = $this->sanitizeUrl($url);
            $attrs = [];
            if (! empty($content['autoplay'])) {
                $attrs[] = 'autoplay';
            }
            if (! empty($content['mute'])) {
                $attrs[] = 'muted';
            }
            if (! empty($content['loop'])) {
                $attrs[] = 'loop';
            }
            $embed = sprintf(
                '<video controls playsinline %s src="%s" style="width:100%%;height:100%%;object-fit:cover"></video>',
                implode(' ', $attrs),
                e($safe)
            );
        } else {
            $embed = '<div class="pb-video-placeholder">Unsupported video URL</div>';
        }

        return sprintf(
            '<div %s><div class="pb-video" style="position:relative;padding-bottom:%s;height:0;overflow:hidden"><div style="position:absolute;top:0;left:0;width:100%%;height:100%%">%s</div></div></div>',
            $this->wrapperAttributes($settings, $context),
            e($padding),
            $embed
        );
    }

    protected function isYouTube(string $url): bool
    {
        return (bool) preg_match('/(youtube\.com|youtu\.be)/i', $url);
    }

    protected function youtubeId(string $url): string
    {
        if (preg_match('/(?:youtu\.be\/|v=|\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        return '';
    }

    protected function isVimeo(string $url): bool
    {
        return (bool) preg_match('/vimeo\.com/i', $url);
    }

    protected function vimeoId(string $url): string
    {
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m)) {
            return $m[1];
        }

        return '';
    }
}
