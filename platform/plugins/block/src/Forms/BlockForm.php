<?php

namespace Botble\Block\Forms;

use Botble\Base\Forms\FieldOptions\ContentFieldOption;
use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\FieldOptions\RepeaterFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\Fields\RepeaterField;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\Block\Http\Requests\BlockRequest;
use Botble\Block\Models\Block;

class BlockForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Block::class)
            ->setValidatorClass(BlockRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required()->toArray())
            ->add(
                'alias',
                TextField::class,
                TextFieldOption::make()
                    ->label(trans('core/base::forms.alias'))
                    ->placeholder(trans('core/base::forms.alias_placeholder'))
                    ->required()
                    ->maxLength(120)
                    ->toArray()
            )
            ->add('section_name', TextareaField::class, DescriptionFieldOption::make()->label(trans('Section Name'))
                    ->placeholder(trans('Section Name'))->toArray())
                    
            ->add('section_heading', TextareaField::class, DescriptionFieldOption::make()->label(trans('Section Sub Heading'))
                    ->placeholder(trans('Section Sub Heading'))->toArray())
                    
            ->add('section_sub_heading', TextareaField::class, DescriptionFieldOption::make()->label(trans('Section Description'))
                    ->placeholder(trans('Section Description'))->toArray())
            ->add('years_label', TextField::class, TextFieldOption::make()
                    ->label(trans('Years Heading'))
                    ->placeholder(trans('Years Heading'))->toArray())
            
            ->add('years', TextField::class, TextFieldOption::make()
                    ->label(trans('Years of Experience'))
                    ->placeholder(trans('Years of Experience'))->toArray())
            ->add('tag', TextField::class, TextFieldOption::make()
                    ->label(trans('Your Partner In Health'))
                    ->placeholder(trans('Your Partner In Health'))->toArray())
         
            ->add('content', EditorField::class, ContentFieldOption::make()->toArray())
            ->add(
                    'repeater_fields',
                    RepeaterField::class,
                    RepeaterFieldOption::make()
                        ->label('Add Custom fields')
                        ->fields([
                            'name' => [ // Requires index key
                                'type' => 'text',
                                'label' => 'Name',
                                'attributes' => [
                                    'name' => 'name',
                                    'value' => null,
                                    'options' => [
                                        'class' => 'form-control',
                                        'data-counter' => 255,
                                    ],
                                ],
                            ],
                            'description' => [
                                'type' => 'textarea',
                                'label' => 'Description',
                                'attributes' => [
                                    'name' => 'description',
                                    'value' => null,
                                    'options' => [
                                        'class' => 'form-control',
                                        'rows' => 4,
                                    ],
                                ],
                            ],
                             'number' => [
                                    'type' => 'number',
                                    'label' => 'Number',
                                    'attributes' => [
                                        'name' => 'number',
                                        'value' => null,
                                        'options' => [
                                            'class' => 'form-control',
                                            'min' => 0,
                                        ],
                                    ],
                                ],
                            'image' => [
                                'type' => 'mediaImage',
                                'label' => 'Image',
                                'attributes' => [
                                    'name' => 'image',
                                    'value' => null,
                                ],
                            ],
                        ]))

                ->add(
                    'button',
                    RepeaterField::class,
                    RepeaterFieldOption::make()
                        ->label('Add Button Details')
                        ->fields([
                            'name' => [ // Requires index key
                                            'type' => 'text',
                                            'label' => 'Button Text',
                                            'attributes' => [
                                                'name' => 'name',
                                                'value' => null,
                                                'options' => [
                                                    'class' => 'form-control',
                                                    'data-counter' => 255,
                                                ],
                                            ],
                                        ],
                            'description' => [
                                                'type' => 'textarea',
                                                'label' => 'Button Link',
                                                'attributes' => [
                                                    'name' => 'description',
                                                    'value' => null,
                                                    'options' => [
                                                        'class' => 'form-control',
                                                        'rows' => 4,
                                                    ],
                                                ],
                                            ],
  
                            'variant' => [ // Requires index key
                                            'type' => 'text',
                                            'label' => 'Variant (Primary/Secondary)',
                                            'attributes' => [
                                                'name' => 'variant',
                                                'value' => null,
                                                'options' => [
                                                        'class' => 'form-control'
                                                ]
                                            ],
                         ],


                            'image' => [
                                            'type' => 'mediaImage',
                                            'label' => 'Icon',
                                            'attributes' => [
                                                'name' => 'image',
                                                'value' => null,
                                            ],
                                        ],

                        ]))
  
                 ->add(
                    'member_images',
                    RepeaterField::class,
                    RepeaterFieldOption::make()
                        ->label('Add Image field')
                        ->fields([
                          
                            'image' => [
                                'type' => 'mediaImage',
                                'label' => 'Image',
                                'attributes' => [
                                    'name' => 'image',
                                    'value' => null,
                                ],
                            ],
                        ]))

            ->add('status', SelectField::class, StatusFieldOption::make()->toArray())
            ->add('image', 
                        MediaImageField::class, 
                        MediaImageFieldOption::make()
                            ->label(__('Image'))
                    )
            ->add('image_2', 
                        MediaImageField::class, 
                        MediaImageFieldOption::make()
                            ->label(__('Second Image '))
                    )
            ->setBreakFieldPoint('status');
    }
}
