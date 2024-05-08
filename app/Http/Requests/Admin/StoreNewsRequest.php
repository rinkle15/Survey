<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if (isset($this->id)) {
            return [
                'title' => 'required',
                'description' => 'required',
                'panchayath' => 'required',
                // 'link' => 'required',
            ];
        } else {
            return [
                'title' => 'required',
                'description' => 'required',
                'panchayath' => 'required',
                // 'link' => 'required',
                'image' => 'required',
            ];
        }
    }
}
