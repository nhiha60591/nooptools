<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBackgroundRemovalRequest extends FormRequest
{
    /** Largest upload in kilobytes (20 MB), as for every server tool. */
    public const MAX_KILOBYTES = 20 * 1024;

    /** Longest side in pixels, so one image cannot exhaust the server's memory. */
    public const MAX_DIMENSION = 6000;

    /**
     * Anyone may use the tool; uploads are rate-limited per IP instead.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'file',
                'mimes:png,jpg,jpeg,webp',
                'max:'.self::MAX_KILOBYTES,
                'dimensions:max_width='.self::MAX_DIMENSION.',max_height='.self::MAX_DIMENSION,
            ],
        ];
    }
}
