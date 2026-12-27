<?php

namespace hexa_package_gptzero\Http\Controllers;

use hexa_core\Http\Controllers\Controller;
use hexa_package_gptzero\Services\GptZeroService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The page where a text can be checked by hand, and the check itself; the settings page is SettingsController's.
 */
class GptZeroController extends Controller
{
    /** Takes the connection to GPTZero. */
    public function __construct(private readonly GptZeroService $service) {}

    /**
     * Raw test page.
     */
    public function raw(): View
    {
        return view('gptzero::raw.index');
    }

    /**
     * Detect AI content.
     */
    public function detect(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => 'required|string|min:10',
        ]);

        return response()->json($this->service->detect($validated['text']));
    }
}
