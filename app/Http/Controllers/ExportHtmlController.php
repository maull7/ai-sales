<?php

namespace App\Http\Controllers;

use App\Models\Funnel;
use App\Models\SalesPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExportHtmlController extends Controller
{
    public function __invoke(Request $request, SalesPage $salesPage): Response|RedirectResponse
    {
        abort_if($salesPage->user_id !== $request->user()->id, 403);

        $funnelId = data_get($salesPage->input_data, 'funnel_id');
        $funnel = is_numeric($funnelId)
            ? Funnel::query()->where('id', (int) $funnelId)->where('user_id', $request->user()->id)->first()
            : null;

        if (! $funnel instanceof Funnel) {
            return redirect()
                ->route('sales-pages.show', $salesPage)
                ->with('status', 'Sales page ini tidak terhubung ke funnel publish, jadi belum bisa export mode publish.');
        }

        $funnel->load('pages');

        $html = view('public.funnels.show', [
            'funnel' => $funnel,
        ])->render();

        return response($html, 200, [
            'Content-Type'        => 'text/html',
            'Content-Disposition' => 'attachment; filename="published-funnel-'.$funnel->slug.'.html"',
        ]);
    }
}
