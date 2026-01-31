<?php

namespace Botble\Category\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class CategoryRequest extends Request
{
    // public function rules(): array
    // {
    //     $id = $this->route('category')?->id;
    //     return [
    //         'title' => ['required', 'string', 'max:220', 'unique:product_categories,title,' . $id],
    //         'status' => Rule::in(BaseStatusEnum::values()),
    //     ];
    // }
    
        public function rules(): array
        {
            /** @var \Botble\Category\Models\Category|null $category */
          

            $category = $this->route('category'); // model or null
            $categoryId = $category ? $category->id : null; // avoid nullsafe operator
        
            return [
                'title' => [
                    'required',
                    'string',
                    'max:220',
                    Rule::unique('product_category', 'title')->ignore($categoryId),
                ],
                'slug' => [
                    'required',
                    'string',
                    'max:220',
                    Rule::unique('product_category', 'slug')->ignore($categoryId),
                ],
                'status' => Rule::in(BaseStatusEnum::values()),
            ];
               
        }
}
