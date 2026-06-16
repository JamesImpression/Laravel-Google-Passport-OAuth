<?php

namespace Impression\GooglePassportOAuth\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMCPOAuthConnectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be authenticated via OAuth middleware
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'connection_name' => 'required|string|max:255',
            'protected_resource_metadata' => 'nullable|array',
            'protected_resource_metadata.scopes' => 'nullable|array',
            'protected_resource_metadata.scopes.*' => 'string',
            'protected_resource_metadata.endpoints' => 'nullable|array',
            'authorization_server_url' => 'required|url',
            'callback_url' => 'required|url',
            'oauth_client_id' => 'nullable|string|max:255',
            'oauth_client_secret' => 'nullable|string',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'connection_name.required' => 'Connection name is required.',
            'authorization_server_url.required' => 'Authorization server URL is required.',
            'authorization_server_url.url' => 'Authorization server URL must be a valid URL.',
            'callback_url.required' => 'Callback URL is required.',
            'callback_url.url' => 'Callback URL must be a valid URL.',
        ];
    }
}
