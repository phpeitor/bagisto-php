<?php

namespace Webkul\Shop\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Webkul\Customer\Facades\Captcha;

class RegistrationRequest extends FormRequest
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
        $rules = [
            'first_name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pM\s\'.\-]+$/u'],
            'last_name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pM\s\'.\-]+$/u'],
            'email' => ['required', 'email:rfc,filter', 'max:120', 'unique:customers,email,NULL,id,channel_id,'.core()->getCurrentChannel()->id],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];

        return Captcha::getValidations($rules);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return Captcha::getValidationMessages();
    }
}
