<?php

namespace App\Http\Controllers;

use App\Models\Funnel;
use App\Models\Lead;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'stats' => [
                ['label' => 'Funnels launched', 'value' => number_format(Funnel::count())],
                ['label' => 'Qualified leads', 'value' => number_format(Lead::count())],
                ['label' => 'Conversion uplift', 'value' => '32%'],
            ],
        ]);
    }
}
