<?php

namespace App\Services;

use App\Models\Funnel;
use App\Models\Lead;

class LeadCaptureService
{
    /**
     * @param array{name:string,email:string,phone:string|null,notes:string|null} $data
     */
    public function capture(Funnel $funnel, array $data, ?string $ipAddress, ?string $userAgent): Lead
    {
        return $funnel->leads()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'notes' => $data['notes'],
            'source' => 'public-funnel',
            'metadata' => [
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ],
        ]);
    }
}
