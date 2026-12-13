<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class TextEditorWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'text-editor';
    }

    public function getTitle(): string
    {
        return 'Text Editor';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'text-left';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'content' => 'Add your text here. You can use basic formatting.',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'content',
                'label'   => 'Text',
                'type'    => 'textarea',
                'default' => 'Add your text here.',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.content' => ['nullable', 'string', 'max:50000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $text    = $content['content'] ?? '';

        // Plain text escaped; newlines to <br> for readability
        $html = nl2br($this->text($text, $context));

        return sprintf(
            '<div %s><div class="pb-text-editor">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $html
        );
    }
}
