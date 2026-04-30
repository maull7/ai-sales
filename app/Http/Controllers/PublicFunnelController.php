<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Funnel;
use App\Services\LeadCaptureService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicFunnelController extends Controller
{
    public function show(Request $request, Funnel $funnel): View
    {
        abort_if($funnel->status !== 'published', 404);

        $request->session()->put('public_mode_locked', true);
        $request->session()->put('public_mode_return_url', route('funnels.public.show', $funnel));

        $funnel->load('pages');

        return view('public.funnels.show', compact('funnel'));
    }

    public function storeLead(
        StoreLeadRequest $request,
        Funnel $funnel,
        LeadCaptureService $leadCaptureService,
    ): RedirectResponse {
        abort_if($funnel->status !== 'published', 404);

        $request->session()->put('public_mode_locked', true);
        $request->session()->put('public_mode_return_url', route('funnels.public.show', $funnel));

        $leadCaptureService->capture(
            $funnel,
            $request->validated(),
            $request->ip(),
            $request->userAgent(),
        );

        return back()->with('status', 'Lead captured successfully.');
    }
}
