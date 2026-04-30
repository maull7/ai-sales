<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Funnel;
use App\Services\LeadCaptureService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PublicFunnelController extends Controller
{
    public function show(Funnel $funnel): View
    {
        abort_if($funnel->status !== 'published', 404);

        $funnel->load('pages');

        return view('public.funnels.show', compact('funnel'));
    }

    public function storeLead(
        StoreLeadRequest $request,
        Funnel $funnel,
        LeadCaptureService $leadCaptureService,
    ): RedirectResponse {
        abort_if($funnel->status !== 'published', 404);

        $leadCaptureService->capture(
            $funnel,
            $request->validated(),
            $request->ip(),
            $request->userAgent(),
        );

        return back()->with('status', 'Lead captured successfully.');
    }
}
