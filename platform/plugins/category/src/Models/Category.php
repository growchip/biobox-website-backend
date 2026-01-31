<?php

namespace Botble\Category\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\Product\Models\Product;

class Category extends BaseModel
{
    protected $table = 'product_category';
    

    protected $fillable = [
        'title', 'slug', 'desc', 'short_desc', 'image', 'icon_image', 'status'
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'title' => SafeContent::class,
    ];
    
    public function products()
    {
        return $this->belongsToMany(Product::class,
        'product_category_product', 'product_category_id',
        'product_id');
    }

}
