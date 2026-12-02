<?php

namespace Webkul\Shop\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Webkul\Core\Rules\PhoneNumber;
use Webkul\Core\Rules\PostCode;
use Webkul\Customer\Rules\VatIdRule;

class AddressRequest extends FormRequest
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
        return [
            'company_name' => ['nullable', 'string', 'max:120'],
            'first_name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pM\s\'.\-]+$/u'],
            'last_name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pM\s\'.\-]+$/u'],
            'address' => ['required', 'array', 'min:1'],
            'address.*' => ['nullable', 'string', 'max:160'],
            'country' => core()->isCountryRequired() ? ['required'] : ['nullable'],
            'state' => core()->isStateRequired() ? ['required'] : ['nullable'],
            'city' => ['required', 'string', 'max:80'],
            'postcode' => core()->isPostCodeRequired() ? ['required', new PostCode] : [new PostCode],
            'phone' => ['required', new PhoneNumber],
            'vat_id' => [(new VatIdRule)->setCountry($this->input('country'))],
            'email' => ['required', 'email:rfc,filter', 'max:120'],
        ];
    }

    /**
     * Attributes.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'address.*' => 'address',
        ];
    }
}
