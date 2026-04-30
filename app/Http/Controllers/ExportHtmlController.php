<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExportHtmlController extends Controller
{
    public function __invoke(Request $request, SalesPage $salesPage): Response
    {
        abort_if($salesPage->user_id !== $request->user()->id, 403);

        $html = view('sales-pages.export', compact('salesPage'))->render();

        return response($html, 200, [
            'Content-Type'        => 'text/html',
            'Content-Disposition' => 'attachment; filename="sales-page-'.$salesPage->id.'.html"',
        ]);
    }
}
