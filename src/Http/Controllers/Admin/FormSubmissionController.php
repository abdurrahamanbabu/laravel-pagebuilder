<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Events\ContactFormSubmitted;
use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\RateLimiter;

class FormSubmissionController extends Controller
{
    /**
     * Public endpoint for contact form widgets.
     * Host apps should listen for ContactFormSubmitted.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $key = 'pagebuilder-form:' . ($request->ip() ?? 'unknown');

        if (RateLimiter::tooManyAttempts($key, 10)) {
            abort(429, 'Too many submissions. Please try again later.');
        }

        RateLimiter::hit($key, 60);

        $data = $request->validate([
            'page_id' => ['nullable', 'integer', 'exists:pagebuilder_pages,id'],
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $page = null;
        if (! empty($data['page_id'])) {
            $page = Page::query()->published()->find($data['page_id']);
        }

        event(new ContactFormSubmitted(
            name: $data['name'],
            email: $data['email'],
            message: $data['message'],
            phone: $data['phone'] ?? null,
            subject: $data['subject'] ?? null,
            page: $page,
            meta: [
                'ip'         => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ],
        ));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been sent.',
            ]);
        }

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}
