<?php
// File: app/Http/Requests/IncidentRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncidentRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'incident_type' => 'required|string|in:Physical Violence,Sexual Violence,Psychological Violence,Economic Abuse,Child Abuse,Stalking/Harassment,Threats,Other',
            'description' => 'required|string|min:10|max:2000',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date|before_or_equal:now',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'incident_type.required' => 'Please select an incident type.',
            'incident_type.in' => 'Please select a valid incident type.',
            'description.required' => 'Please provide a description of the incident.',
            'description.min' => 'The description must be at least 10 characters long.',
            'description.max' => 'The description may not be greater than 2000 characters.',
            'location.required' => 'Please specify the location where the incident occurred.',
            'location.max' => 'The location may not be greater than 255 characters.',
            'incident_date.required' => 'Please provide the date and time of the incident.',
            'incident_date.date' => 'Please provide a valid date and time.',
            'incident_date.before_or_equal' => 'The incident date cannot be in the future.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image.max' => 'The image may not be greater than 10MB.',
        ];
    }

    public function attributes()
    {
        return [
            'incident_type' => 'incident type',
            'description' => 'description',
            'location' => 'location',
            'incident_date' => 'incident date',
            'image' => 'supporting image',
        ];
    }

    protected function prepareForValidation()
    {
        // Clean and prepare data before validation
        $this->merge([
            'description' => trim($this->description),
            'location' => trim($this->location),
        ]);
    }
}