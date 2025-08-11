<?php

namespace App\Http\Requests;

use App\Models\Purpose;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyPurposeRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('purpose_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:purposes,id',
        ];
    }
}
