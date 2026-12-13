<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ContactFormWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'contact-form';
    }

    public function getTitle(): string
    {
        return 'Contact Form';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'envelope';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'title'         => 'Contact Us',
            'submit_label'  => 'Send Message',
            'success_msg'   => 'Thank you! Your message has been sent.',
            'show_phone'    => false,
            'show_subject'  => true,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'title',
                'label'   => 'Form Title',
                'type'    => 'text',
                'default' => 'Contact Us',
            ],
            [
                'name'    => 'submit_label',
                'label'   => 'Submit Button',
                'type'    => 'text',
                'default' => 'Send Message',
            ],
            [
                'name'    => 'success_msg',
                'label'   => 'Success Message',
                'type'    => 'text',
                'default' => 'Thank you!',
            ],
            [
                'name'    => 'show_phone',
                'label'   => 'Show phone field',
                'type'    => 'toggle',
                'default' => false,
            ],
            [
                'name'    => 'show_subject',
                'label'   => 'Show subject field',
                'type'    => 'toggle',
                'default' => true,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.title'        => ['nullable', 'string', 'max:255'],
            'content.submit_label' => ['nullable', 'string', 'max:100'],
            'content.success_msg'  => ['nullable', 'string', 'max:500'],
            'content.show_phone'   => ['nullable', 'boolean'],
            'content.show_subject' => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $title   = $this->text($content['title'] ?? 'Contact Us', $context);
        $submit  = $this->text($content['submit_label'] ?? 'Send Message', $context);
        $showPhone   = ! empty($content['show_phone']);
        $showSubject = ! empty($content['show_subject']);

        // Form posts to a host-defined endpoint; package does not process submissions.
        // Host apps should listen for the form or override this widget.
        $fields = '';
        $fields .= '<div class="pb-form-group"><label>Name</label><input type="text" name="name" required class="pb-form-control"></div>';
        $fields .= '<div class="pb-form-group"><label>Email</label><input type="email" name="email" required class="pb-form-control"></div>';
        if ($showPhone) {
            $fields .= '<div class="pb-form-group"><label>Phone</label><input type="tel" name="phone" class="pb-form-control"></div>';
        }
        if ($showSubject) {
            $fields .= '<div class="pb-form-group"><label>Subject</label><input type="text" name="subject" class="pb-form-control"></div>';
        }
        $fields .= '<div class="pb-form-group"><label>Message</label><textarea name="message" rows="5" required class="pb-form-control"></textarea></div>';
        $fields .= '<button type="submit" class="pb-btn pb-btn-md">' . $submit . '</button>';

        $action = route('pagebuilder.form.submit');
        $csrf = csrf_token();
        $pageId = $context->get('page_id');
        $hidden = '<input type="hidden" name="_token" value="' . e($csrf) . '">';
        if ($pageId) {
            $hidden .= '<input type="hidden" name="page_id" value="' . e((string) $pageId) . '">';
        }

        return sprintf(
            '<div %s><div class="pb-contact-form"><h3 class="pb-form-title">%s</h3><form class="pb-form" method="post" action="%s">%s%s</form></div></div>',
            $this->wrapperAttributes($settings, $context),
            $title,
            e($action),
            $hidden,
            $fields
        );
    }
}
