<?php

namespace App\Http\Controllers;

use App\Services\AiSalesPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AiPreviewController extends Controller
{
    public function __invoke(Request $request, AiSalesPageService $service): JsonResponse
    {
        $data = $request->validate([
            'product_name'            => ['required', 'string', 'max:255'],
            'description'             => ['nullable', 'string'],
            'features'                => ['required', 'array', 'min:1', 'max:10'],
            'features.*'              => ['required', 'string', 'max:255'],
            'target_audience'         => ['nullable', 'string', 'max:255'],
            'price'                   => ['nullable', 'string', 'max:100'],
            'unique_selling_points'   => ['nullable', 'array', 'max:5'],
            'unique_selling_points.*' => ['string', 'max:255'],
        ]);

        try {
            $salesPage = $service->generateSalesPage($data, $request->user()->id);

            return response()->json(['data' => $salesPage->content_json]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
