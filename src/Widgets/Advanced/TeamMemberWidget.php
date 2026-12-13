<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class TeamMemberWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'team-member';
    }

    public function getTitle(): string
    {
        return 'Team Member';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'person';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'name'   => 'John Doe',
            'role'   => 'Designer',
            'bio'    => '',
            'image'  => '',
            'link'   => '',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'image',
                'label'   => 'Photo URL',
                'type'    => 'url',
                'default' => '',
            ],
            [
                'name'    => 'name',
                'label'   => 'Name',
                'type'    => 'text',
                'default' => 'John Doe',
            ],
            [
                'name'    => 'role',
                'label'   => 'Role',
                'type'    => 'text',
                'default' => 'Designer',
            ],
            [
                'name'    => 'bio',
                'label'   => 'Bio',
                'type'    => 'textarea',
                'default' => '',
            ],
            [
                'name'    => 'link',
                'label'   => 'Profile Link',
                'type'    => 'url',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.image' => ['nullable', 'string', 'max:1000'],
            'content.name'  => ['nullable', 'string', 'max:255'],
            'content.role'  => ['nullable', 'string', 'max:255'],
            'content.bio'   => ['nullable', 'string', 'max:2000'],
            'content.link'  => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $name    = $this->text($content['name'] ?? '', $context);
        $role    = $this->text($content['role'] ?? '', $context);
        $bio     = $this->text($content['bio'] ?? '', $context);
        $image   = $this->sanitizeUrl($content['image'] ?? null);
        $link    = $this->sanitizeUrl($content['link'] ?? null);

        $img = $image !== ''
            ? '<img src="' . e($image) . '" alt="' . $name . '" style="width:100%;max-width:200px;border-radius:8px;object-fit:cover" loading="lazy">'
            : '<div class="pb-image-placeholder" style="width:120px;height:120px;border-radius:50%;margin:0 auto">Photo</div>';

        $body = sprintf(
            '<div class="pb-team-photo">%s</div><h3 class="pb-team-name">%s</h3><div class="pb-team-role">%s</div>%s',
            $img,
            $name,
            $role,
            $bio !== '' ? '<p class="pb-team-bio">' . nl2br($bio) . '</p>' : ''
        );

        if ($link !== '') {
            $body = '<a href="' . e($link) . '">' . $body . '</a>';
        }

        return sprintf(
            '<div %s><div class="pb-team-member" style="text-align:center">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $body
        );
    }
}
