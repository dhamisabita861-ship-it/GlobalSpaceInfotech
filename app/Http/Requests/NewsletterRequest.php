<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsletterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => ['required', 'string', 'email', 'max:180', 'unique:newsletter_subscribers,email'],
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => 'This email address is already subscribed to our newsletter.',
        ];
    }
}
