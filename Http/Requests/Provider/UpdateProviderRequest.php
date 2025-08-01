<?php

namespace Modules\ServerManager\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProviderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $editPermission = user()->permission('edit_provider');
        return in_array($editPermission, ['all', 'added', 'owned', 'both']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'type' => 'required|in:domain,hosting,both',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => __('servermanager::validation.attributes.name'),
            'url' => __('servermanager::validation.attributes.url'),
            'type' => __('servermanager::validation.attributes.type'),
            'description' => __('servermanager::validation.attributes.description'),
            'status' => __('servermanager::validation.attributes.status'),
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => __('servermanager::validation.messages.name_required'),
            'name.max' => __('servermanager::validation.messages.name_max'),
            'url.required' => __('servermanager::validation.messages.url_required'),
            'url.url' => __('servermanager::validation.messages.url_invalid'),
            'url.max' => __('servermanager::validation.messages.url_max'),
            'type.required' => __('servermanager::validation.messages.type_required'),
            'type.in' => __('servermanager::validation.messages.type_invalid'),
            'description.max' => __('servermanager::validation.messages.description_max'),
            'status.required' => __('servermanager::validation.messages.status_required'),
            'status.in' => __('servermanager::validation.messages.status_invalid'),
        ];
    }
}
