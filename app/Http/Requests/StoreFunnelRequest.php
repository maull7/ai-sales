<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFunnelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'product_name'            => ['required', 'string', 'max:255'],
            'description'             => ['required', 'string', 'max:2000'],
            'features'                => ['required', 'array', 'min:1', 'max:10'],
            'features.*'              => ['required', 'string', 'max:255'],
            'target_audience'         => ['required', 'string', 'max:255'],
            'price'                   => ['required', 'string', 'max:100'],
            'unique_selling_points'   => ['nullable', 'array', 'max:5'],
            'unique_selling_points.*' => ['string', 'max:255'],
            'style_template'          => ['required', Rule::in(['minimalist', 'bold', 'corporate'])],
            'status'                  => ['required', Rule::in(['draft', 'published'])],
            // AI-generated — optional, auto-filled from ai_content_json
            'name'                    => ['nullable', 'string', 'max:255'],
            'headline'                => ['nullable', 'string', 'max:255'],
            'subheadline'             => ['nullable', 'string', 'max:255'],
            'cta_label'               => ['nullable', 'string', 'max:80'],
            'ai_content_json'         => ['nullable', 'json'],
        ];
    }
}
