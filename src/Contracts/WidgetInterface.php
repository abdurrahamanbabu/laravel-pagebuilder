<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Contracts;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;

interface WidgetInterface
{
    /**
     * Unique machine name of the widget (e.g. "heading").
     */
    public function getName(): string;

    /**
     * Human-readable title shown in the editor.
     */
    public function getTitle(): string;

    /**
     * Category: basic | layout | advanced
     */
    public function getCategory(): string;

    /**
     * Icon class or SVG identifier for the sidebar.
     */
    public function getIcon(): string;

    /**
     * Default settings applied when the widget is dropped onto the canvas.
     */
    public function getDefaultSettings(): array;

    /**
     * Content tab controls definition (form fields).
     */
    public function getContentControls(): array;

    /**
     * Style tab controls definition.
     */
    public function getStyleControls(): array;

    /**
     * Advanced tab controls definition.
     */
    public function getAdvancedControls(): array;

    /**
     * Validation rules for the widget settings.
     */
    public function rules(): array;

    /**
     * Render the widget to HTML.
     *
     * @param  array  $settings  Validated settings
     * @param  array  $children  Already-rendered HTML of child elements
     * @param  RenderContext  $context
     */
    public function render(array $settings, array $children, RenderContext $context): string;

    /**
     * Whether this widget can contain other widgets.
     */
    public function isContainer(): bool;
}
