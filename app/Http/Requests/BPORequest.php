<?php
// File: app/Http/Requests/BPORequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BPORequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && (auth()->user()->isBarangayOfficial() || auth()->user()->isAdmin());
    }

    public function rules()
    {
        return [
            'incident_id' => 'required|exists:incidents,id',
            'respondent_name' => 'required|string|max:255',
            'respondent_address' => 'required|string|max:500',
            'petitioner_name' => 'required|string|max:255',
            'petitioner_address' => 'required|string|max:500',
            'protection_orders' => 'required|string|max:2000',
            'effective_date' => 'required|date|after_or_equal:today',
            'expiry_date' => 'required|date|after:effective_date',
            'conditions' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'incident_id.required' => 'An incident must be selected.',
            'incident_id.exists' => 'The selected incident is not valid.',
            'respondent_name.required' => 'The respondent name is required.',
            'respondent_name.max' => 'The respondent name may not exceed 255 characters.',
            'respondent_address.required' => 'The respondent address is required.',
            'respondent_address.max' => 'The respondent address may not exceed 500 characters.',
            'petitioner_name.required' => 'The petitioner name is required.',
            'petitioner_name.max' => 'The petitioner name may not exceed 255 characters.',
            'petitioner_address.required' => 'The petitioner address is required.',
            'petitioner_address.max' => 'The petitioner address may not exceed 500 characters.',
            'protection_orders.required' => 'Please specify the protection orders.',
            'protection_orders.max' => 'The protection orders may not exceed 2000 characters.',
            'effective_date.required' => 'Please specify when the BPO becomes effective.',
            'effective_date.after_or_equal' => 'The effective date cannot be in the past.',
            'expiry_date.required' => 'Please specify when the BPO expires.',
            'expiry_date.after' => 'The expiry date must be after the effective date.',
            'conditions.max' => 'The additional conditions may not exceed 1000 characters.',
        ];
    }

    public function attributes()
    {
        return [
            'incident_id' => 'incident',
            'respondent_name' => 'respondent name',
            'respondent_address' => 'respondent address',
            'petitioner_name' => 'petitioner name',
            'petitioner_address' => 'petitioner address',
            'protection_orders' => 'protection orders',
            'effective_date' => 'effective date',
            'expiry_date' => 'expiry date',
            'conditions' => 'additional conditions',
        ];
    }

    protected function prepareForValidation()
    {
        // Clean and prepare data before validation
        $this->merge([
            'respondent_name' => trim($this->respondent_name),
            'respondent_address' => trim($this->respondent_address),
            'petitioner_name' => trim($this->petitioner_name),
            'petitioner_address' => trim($this->petitioner_address),
            'protection_orders' => trim($this->protection_orders),
            'conditions' => $this->conditions ? trim($this->conditions) : null,
        ]);
    }
}