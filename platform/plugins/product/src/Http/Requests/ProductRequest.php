<?php

namespace Botble\Product\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ProductRequest extends Request
{
    public function rules(): array
    {
  
        $id = $this->get('id') ?? $this->input('id') ?? optional($this->route('product'))->id;
        
        return [

            'title' => ['required', 'string', 'max:220'],
            'slug' => [
                        'required',
                        'string',
                        'max:220',
                        'unique:products,slug,' . $id,
                    ],
            'status' => Rule::in(BaseStatusEnum::values()),
        ];
    }
}
