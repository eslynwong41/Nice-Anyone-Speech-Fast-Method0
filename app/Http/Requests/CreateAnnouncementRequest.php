<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAnnouncementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'type'        => 'required|in:normal,special',
            'language'    => 'required|string|max:10',
            'description' => 'required|string',
            'status'      => 'required|boolean',
            'admin_id'    => 'nullable|integer',
        ];
    }
}
