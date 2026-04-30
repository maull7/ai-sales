<?php

namespace App\Services;

use App\Models\User;

class DashboardService
{
    public function __construct(
        public FunnelService $funnelService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function build(User $user): array
    {
        return [
            'metrics' => $this->funnelService->metricsFor($user),
            'recentFunnels' => $this->funnelService->recentFunnels($user),
        ];
    }
}
