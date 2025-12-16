<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStatistikRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "santri_putra" => "required|integer",
            "santri_putri" => "required|integer",
            "lembaga_pendidikan" => "required|integer",
            "pengajar" => "required|integer",
            "ekstra_kurikuler" => "required|integer",
            "unit_usaha" => "required|integer",
        ];
    }
}
