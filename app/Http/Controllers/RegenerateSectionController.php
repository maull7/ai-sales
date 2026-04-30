<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use App\Services\AiSalesPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class RegenerateSectionController extends Controller
{
    public function __invoke(Request $request, SalesPage $salesPage, AiSalesPageService $service): JsonResponse
    {
        abort_if($salesPage->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'section'     => ['required', 'string', 'in:headline,subheadline,benefits,features,price,CTA,testimonial'],
            'instruction' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $updated = $service->regenerateSection(
                $salesPage->content_json,
                $data['section'],
                $data['instruction'] ?? null,
            );

            $salesPage->update(['content_json' => $updated]);

            return response()->json(['data' => $updated]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
