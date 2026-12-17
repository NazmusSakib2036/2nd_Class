<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactStoreRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function __construct(protected ContactService $contactService) {}

    public function store(ContactStoreRequest $request): RedirectResponse|JsonResponse
    {
        $this->contactService->storeAndNotify(
            $request->validated(),
            $request->ip(),
            $request->userAgent(),
        );

        $successMessage = 'Thank you for reaching out. Your message has been received and I will respond shortly.';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => $successMessage,
            ], 201);
        }

        return redirect()
            ->to(route('home').'#contact')
            ->with('contact_success', $successMessage);
    }
}
