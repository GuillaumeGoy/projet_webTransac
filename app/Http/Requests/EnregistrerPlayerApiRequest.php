<?php

namespace App\Http\Requests;

use App\Models\Player;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerPlayerApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Gate::allows('create', Player::class);
        }

        return Gate::allows('update', $this->route('player'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name' => [$presence, 'string', 'max:120'],
            'team_id' => ['sometimes', 'nullable', 'int', 'max:200'],
            'user_id' => [$presence, 'int', 'max:200'],
        ];
    }
}
