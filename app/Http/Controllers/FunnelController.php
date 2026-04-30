<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFunnelRequest;
use App\Models\Funnel;
use App\Models\FunnelPage;
use App\Models\SalesPage;
use App\Services\AiSalesPageService;
use App\Services\FunnelService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class FunnelController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Funnel::class);

        $funnels = $request->user()
            ->funnels()
            ->withCount('leads')
            ->latest()
            ->get();

        return view('funnels.index', compact('funnels'));
    }

    public function create(): View
    {
        $this->authorize('create', Funnel::class);

        return view('funnels.create');
    }

    public function store(StoreFunnelRequest $request, FunnelService $funnelService): RedirectResponse
    {
        $this->authorize('create', Funnel::class);

        $funnel = $funnelService->create($request->user(), $request->validated());

        return redirect()
            ->route('funnels.show', $funnel)
            ->with('status', 'Funnel created successfully.');
    }

    public function show(Funnel $funnel): View
    {
        $this->authorize('view', $funnel);

        $funnel->load(['pages', 'leads']);

        return view('funnels.show', compact('funnel'));
    }

    public function edit(Funnel $funnel): View
    {
        $this->authorize('update', $funnel);

        return view('funnels.edit', compact('funnel'));
    }

    public function update(StoreFunnelRequest $request, Funnel $funnel, FunnelService $funnelService): RedirectResponse
    {
        $this->authorize('update', $funnel);

        $funnelService->update($funnel, $request->validated());

        return redirect()
            ->route('funnels.show', $funnel)
            ->with('status', 'Funnel updated successfully.');
    }

    public function togglePublish(Funnel $funnel): RedirectResponse
    {
        $this->authorize('update', $funnel);

        $isPublishing = $funnel->status === 'draft';

        $funnel->update([
            'status'       => $isPublishing ? 'published' : 'draft',
            'published_at' => $isPublishing ? now() : null,
        ]);

        $msg = $isPublishing
            ? 'Kampanye berhasil dipublish! Link publik sudah aktif.'
            : 'Kampanye dikembalikan ke draft.';

        return back()->with('status', $msg);
    }

    public function regenerateSection(
        Request $request,
        Funnel $funnel,
        AiSalesPageService $aiSalesPageService,
    ): JsonResponse {
        $this->authorize('update', $funnel);

        $data = $request->validate([
            'section' => ['required', 'string'],
            'instruction' => ['nullable', 'string', 'max:300'],
        ]);

        $page = $funnel->pages()->where('slug', 'landing-page')->first();

        if (! $page instanceof FunnelPage) {
            return response()->json(['error' => 'Landing page content not found.'], 404);
        }

        $content = $page->content ?? [];
        $generated = is_array($content['generated'] ?? null) ? $content['generated'] : [];

        if ($generated === []) {
            return response()->json(['error' => 'No AI content available to regenerate.'], 422);
        }

        try {
            $updatedGenerated = $aiSalesPageService->regenerateSection(
                $generated,
                $data['section'],
                $data['instruction'] ?? null,
            );
        } catch (RuntimeException $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }

        $page->update([
            'content' => array_merge($content, ['generated' => $updatedGenerated]),
        ]);

        SalesPage::create([
            'user_id' => $funnel->user_id,
            'product_name' => $funnel->product_name,
            'style_template' => $funnel->style_template,
            'input_data' => [
                'funnel_id' => $funnel->id,
                'section' => $data['section'],
                'instruction' => $data['instruction'] ?? null,
            ],
            'content_json' => $updatedGenerated,
        ]);

        return response()->json(['data' => $updatedGenerated]);
    }
}
