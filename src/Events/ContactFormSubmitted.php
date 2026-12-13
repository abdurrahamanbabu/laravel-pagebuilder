<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Events;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $message,
        public ?string $phone = null,
        public ?string $subject = null,
        public ?Page $page = null,
        public array $meta = [],
    ) {}
}
