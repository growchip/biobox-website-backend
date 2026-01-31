<?php

namespace Botble\Block\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\Base\Models\Concerns\HasSlug;

class Block extends BaseModel
{
    use HasSlug;

    protected $table = 'blocks';

    protected $fillable = [
        'name',
        'alias',
        'section_name',
        'section_heading', 
        'section_sub_heading',
        'years_label',
        'years',
        'tag',
        'button',
        'repeater_fields',
        'member_images',
        'description',
        'content',
        'status',
        'image',
        'image_2',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'content' => SafeContent::class,
        'description' => SafeContent::class,
    //         'button' => 'array',
    // 'repeater_fields' => 'array',
    // 'member_images' => 'array',
        
    ];

    protected static function booted(): void
    {
        self::saving(function (self $model) {
            $model->alias = self::createSlug($model->alias, $model->getKey(), 'alias');
        });
    }
}
