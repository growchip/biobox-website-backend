<?php

namespace Botble\Product\Models;

use Illuminate\Support\Str;
use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\Category\Models\Category;
use Botble\ProductType\Models\Producttype;
use Illuminate\Support\Facades\Log;
use Botble\Slug\Facades\SlugHelper;

class Product extends BaseModel
{
    protected $table = 'products';

    protected $fillable = [
        'type_id', 'title','slug', 'desc', 'brand_name', 'combination', 'image', 'pack', 'mrp', 'status', 'is_featured'
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        // apply SafeContent to title (not 'name' because your column is 'title')
        'title' => SafeContent::class,
    ];

    /**
     * Many-to-Many relation to categories.
     * Pivot table: product_category (columns: product_id, category_id)
     */
     protected static function boot()
    {
        parent::boot();
            SlugHelper::registerModule(Product::class);
            SlugHelper::setPrefix(Product::class, 'products');
           static::saving(function ($product) {
            if (!$product->slug) {
                $slug = Str::slug($product->name);
                $originalSlug = $slug;
                $i = 1;
    
                // Ensure unique slug
                while (SlugHelper::getSlug($slug, SlugHelper::getPrefix(Product::class))) {
                    $slug = $originalSlug . '-' . $i++;
                }
    
                // Create or update the slug
                SlugHelper::createSlug($product, $slug);
            }
        });
    }
     
    public function categories()
    {
        return $this->belongsToMany(
            \Botble\Category\Models\Category::class,
            'product_category_product',
            'product_id',
            'product_category_id'
        );
    }


    public function type()
    {
        return $this->belongsTo(Producttype::class);
    }
}


