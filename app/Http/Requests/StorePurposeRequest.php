<?php

namespace App\Http\Requests;

use App\Models\Purpose;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePurposeRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('purpose_create');
    }

    public function rules()
    {
        return [
            'code' => [
                'string',
                'required',
            ],
        ];
    }
}
