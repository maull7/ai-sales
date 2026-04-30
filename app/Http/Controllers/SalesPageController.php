<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SalesPageController extends Controller
{
    public function index(Request $request): View
    {
        $salesPages = $request->user()
            ->salesPages()
            ->latest()
            ->paginate(12);

        return view('sales-pages.index', compact('salesPages'));
    }

    public function show(Request $request, SalesPage $salesPage): View
    {
        abort_if($salesPage->user_id !== $request->user()->id, 403);

        return view('sales-pages.show', compact('salesPage'));
    }

    public function destroy(Request $request, SalesPage $salesPage): RedirectResponse
    {
        abort_if($salesPage->user_id !== $request->user()->id, 403);

        $salesPage->delete();

        return redirect()->route('sales-pages.index')->with('status', 'Sales page deleted.');
    }
}
