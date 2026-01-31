<?php

use Botble\Theme\Events\RenderingThemeOptionSettings;

app('events')->listen(RenderingThemeOptionSettings::class, function () {
    theme_option()
 
        ->setField([
            'id' => 'primary_color',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'customColor',
            'label' => __('Primary color'),
            'attributes' => [
                'name' => 'primary_color',
                'value' => '#AF0F26',
            ],
        ])
        ->setField([
            'id' => 'footer_logo',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'mediaImage',
            'label' => __('Default Footer Logo (1920x170px)'),
            'attributes' => [
                'name' => 'footer_logo',
                'value' => null,
            ],
        ])
    
          ->setField([
            'id' => 'subscription_title',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Subscription Title'),
            'attributes' => [
                'name' => 'subscription_title',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])

        ->setField([
            'id' => 'site_description',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'textarea',
            'label' => __('Site description'),
            'attributes' => [
                'name' => 'site_description',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'address',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Address'),
            'attributes' => [
                'name' => 'address',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'comapany_iframe',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'textarea',
            'label' => __('Company Address Map'),
            'attributes' => [
                'name' => 'comapany_iframe',
                'value' => 'https://www.google.com/maps/embed?pb=!1m22!1m12!1m3!1d109843.73773744499!2d76.73561985157353!3d30.644755311763365!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m7!3e6!4m3!3m2!1d30.6446336!2d76.81802239999999!4m1!2sHB%20NO.234%2CPabhat%2CZirakpur%20SAS%20Nagar(Mohali)!5e0!3m2!1sen!2sin!4v1756896332111!5m2!1sen!2sin',
            ],
        ])
        ->setField([
            'id' => 'website',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'url',
            'label' => __('Website'),
            'attributes' => [
                'name' => 'website',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'contact_email',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'email',
            'label' => __('Email'),
            'attributes' => [
                'name' => 'contact_email',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 120,
                ],
            ],
        ])
         ->setField([
            'id' => 'contact_phone',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Contact Number'),
            'attributes' => [
                'name' => 'contact_phone',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'facebook_comment_enabled_in_gallery',
            'section_id' => 'opt-text-subsection-facebook-integration',
            'type' => 'customSelect',
            'label' => __('Enable Facebook comment in the gallery detail?'),
            'attributes' => [
                'name' => 'facebook_comment_enabled_in_gallery',
                'list' => [
                    'no' => trans('core/base::base.no'),
                    'yes' => trans('core/base::base.yes'),
                ],
                'value' => 'no',
            ],
        ])
           
    
    //   ->setSection([
    //         'title'      => 'Hero Section',
    //         'desc'       => 'First Section on homepage',
    //         'id'         => 'opt-hero-section',
    //         'icon'       => 'fa fa-rocket',
    //         'subsection' => true,
            
    //     ])

    //     ->setField([
    //         'id' => 'Hero_Section_description',
    //         'section_id' => 'opt-hero-section',
    //         'type' => 'textarea',
    //         'label' => 'Hero Section Description',
    //         'attributes' => [
    //             'name' => 'hero_section_description',
    //             'value' => 'Recognized by leading global healthcare authorities for our quality and compliance.',
    //             'options' => [
    //                 'class' => 'form-control',
    //             ],
    //         ],
    //     ])
    
        
    //     ->setField([
    //         'id' => 'hero_image_1',
    //         'section_id' => 'opt-hero-section',
    //         'type' => 'mediaImage',
    //         'label' => 'Hero Section Image 1',
    //         'attributes' => [
    //             'name' => 'hero_image_1',
    //             'value' => null,
    //         ],
    //     ])
    //     ->setField([
    //         'id' => 'hero_image_2',
    //         'section_id' => 'opt-hero-section',
    //         'type' => 'mediaImage',
    //         'label' => 'Hero Section Image 2',
    //         'attributes' => [
    //             'name' => 'hero_image_2',
    //             'value' => null,
    //         ],
    //     ])
    //     ->setField([
    //         'id' => 'hero_image_3',
    //         'section_id' => 'opt-hero-section',
    //         'type' => 'mediaImage',
    //         'label' => 'Hero Section Image 3',
    //         'attributes' => [
    //             'name' => 'hero_image_3',
    //             'value' => null,
    //         ],
    //     ]);
        // =========About Section=======
        
           // =============
        // theme_option()->setSection([
        //     'title'      => 'About Section',
        //     'desc'       => 'About Section on homepage',
        //     'id'         => 'opt-about-section',
        //     'icon'       => 'fa fa-pills',
        //     'subsection' => true,
            
        // ])

        // ->setField([
        //     'id' => 'About_Section_Name',
        //     'section_id' => 'opt-about-section',
        //     'type' => 'text',
        //     'label' => 'Name',
        //     'attributes' => [
        //         'name' => 'about_section_name',
        //         'value' => 'About Us',
        //         'options' => [
        //             'class' => 'form-control',
        //         ],
        //     ],
        // ])
    
        // ->setField([
        //     'id' => 'About_Section_Heading',
        //     'section_id' => 'opt-about-section',
        //     'type' => 'textarea',
        //     'label' => 'Heading',
        //     'attributes' => [
        //         'name' => 'about_section_heading',
        //         'value' => 'About Us',
        //         'options' => [
        //             'class' => 'form-control',
        //         ],
        //     ],
        // ])
        // ====================Feature
        
         ->setField([
            'id' => 'About_Section_Feature-1',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'First Feature',
            'attributes' => [
                'name' => 'about_section_feature_1',
                'value' => 'High-Quality Products',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
         ->setField([
            'id' => 'About_Section_Feature-2',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'Second Feature',
            'attributes' => [
                'name' => 'about_section_feature_2',
                'value' => 'Marketing & Promotional Support',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ]) 
         ->setField([
            'id' => 'About_Section_Feature-3',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'Third Feature',
            'attributes' => [
                'name' => 'about_section_feature_3',
                'value' => 'Third-Party Manufacturing',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        
         ->setField([
            'id' => 'About_Section_Feature-4',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'Fourth Feature',
            'attributes' => [
                'name' => 'about_section_feature_4',
                'value' => 'Monopoly Rights',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        
         ->setField([
            'id' => 'About_Section_Feature-5',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'Fifth Feature',
            'attributes' => [
                'name' => 'about_section_feature_5',
                'value' => 'Affordable Pricing',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        
 
         ->setField([
                'id' => 'About_Section_Information',
                'section_id' => 'opt-about-section',
                'type' => 'textarea',
                'label' => 'Biobox Information',
                'attributes' => [
                    'name' => 'about_information',
                    'value' => 'While we believe we are more than just numbers, the depth of our laboratories is pretty impressive.',
                ],
            ])
               
               
        ->setField([
            'id' => 'about_section_main_image',
            'section_id' => 'opt-about-section',
            'type' => 'mediaImage',
            'label' => 'Image',
            'attributes' => [
                'name' => 'main_image',
                'value' => '',
            ],
        ])
        
    
     
        ->setField([
            'id' => 'About_Section_Icon_1_Text',
            'section_id' => 'opt-about-section',
            'type' => 'text',
            'label' => 'Icon 1 Title',
            'attributes' => [
                'name' => 'icon_1_title',
                'value' => 'Strict Quality Practices',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        
           ->setField([
            'id' => 'about_section_icon_1',
            'section_id' => 'opt-about-section',
            'type' => 'mediaImage',
            'label' => 'Icon Image',
            'attributes' => [
                'name' => 'icon_1_image',
                'value' => '',
            ],
        ]);

        // =====================
        // WHY CHOOSE US SECTION
        // =====================
        //   theme_option()->setSection([
        //         'title'      => 'Why Choose Us',
        //         'desc'       => 'Manage Why Choose Us section on the homepage',
        //         'id'         => 'opt-why-us-section',
        //         'icon'       => 'fa fa-bullseye',
        //          'subsection' => true,
        //     ])

        //      ->setField([
        //         'id' => 'why_choose_us_name',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'text',
        //         'label' => 'Name',
        //         'attributes' => [
        //             'name' => 'why_choose_us_name',
        //             'value' => 'Why Choose Us',
        //             'options' => [
        //                 'class' => 'form-control',
        //             ],
        //         ],
        //     ])
        //      ->setField([
        //         'id' => 'why_choose_us_description',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'text',
        //         'label' => 'Description',
        //         'attributes' => [
        //             'name' => 'why_choose_us_description',
        //             'value' => 'Choose BioBox Pharma for high-quality, affordable, and innovative pharmaceutical products manufactured in WHO-GMP-certified facilities. We offer monopoly-based PCD franchise opportunities.',
        //             'options' => [
        //                 'class' => 'form-control',
        //             ],
        //         ],
        // ])
        
        // ->setField([
        //     'id' => 'mission_title',
        //     'section_id' => 'opt-why-us-section',
        //     'type' => 'text',
        //     'label' => __('Mission Title'),
        //     'attributes' => [
        //         'name' => 'mission_title',
        //         'value' => 'Mission',
        //         'options' => [
        //             'class' => 'form-control',
        //         ],
        //     ],
        // ])
        // ->setField([
        //     'id' => 'mission_description',
        //     'section_id' => 'opt-why-us-section',
        //     'type' => 'textarea',
        //     'label' => __('Mission Description'),
        //     'attributes' => [
        //         'name' => 'mission_description',
        //         'value' => 'Biobox Pharma commitment to enhancing health through innovative and effective pharmaceutical solutions.',
        //         'options' => [
        //             'class' => 'form-control',
        //             'rows' => 3,
        //         ],
        //     ],
        // ])
        // ->setField([
        //     'id' => 'mission_image1',
        //     'section_id' => 'opt-why-us-section',
        //     'type' => 'mediaImage',
        //     'label' => __('Mission Image 1'),
        //     'attributes' => [
        //         'name' => 'mission_image1',
        //         'value' => null,
        //     ],
        // ])
        // ->setField([
        //     'id' => 'mission_image2',
        //     'section_id' => 'opt-why-us-section',
        //     'type' => 'mediaImage',
        //     'label' => __('Mission Image 2'),
        //     'attributes' => [
        //         'name' => 'mission_image2',
        //         'value' => null,
        //     ],
        // ])

        // // Vision Section
        //     ->setField([
        //         'id' => 'vision_title',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'text',
        //         'label' => __('Vision Title'),
        //         'attributes' => [
        //             'name' => 'vision_title',
        //             'value' => 'Vision',
        //             'options' => [
        //                 'class' => 'form-control',
        //             ],
        //         ],
        //     ])
        //     ->setField([
        //         'id' => 'vision_description',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'textarea',
        //         'label' => __('Vision Description'),
        //         'attributes' => [
        //             'name' => 'vision_description',
        //             'value' => 'Express the aspiration to be a leading provider of accessible healthcare products nationwide.',
        //             'options' => [
        //                 'class' => 'form-control',
        //                 'rows' => 3,
        //             ],
        //         ],
        //     ]) 
        //     ->setField([
        //         'id' => 'vision_image1',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'mediaImage',
        //         'label' => __('Vision Image 1'),
        //         'attributes' => [
        //             'name' => 'vision_image1',
        //             'value' => null,
        //         ],
        //     ])
        //     ->setField([
        //         'id' => 'vision_image2',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'mediaImage',
        //         'label' => __('Vision Image 2'),
        //         'attributes' => [
        //             'name' => 'vision_image2',
        //             'value' => null,
        //         ],
        //     ])
        
        // // Values Section
        // // theme_option() 
        
        //     ->setField([
        //         'id' => 'values_title',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'text',
        //         'label' => __('Values Title'),
        //         'attributes' => [
        //             'name' => 'values_title',
        //             'value' => 'Values',
        //             'options' => [
        //                 'class' => 'form-control',
        //             ],
        //         ],
        //     ]) 
        //     ->setField([
        //         'id' => 'values_description',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'textarea',
        //         'label' => __('Values Description'),
        //         'attributes' => [
        //             'name' => 'values_description',
        //             'value' => 'Emphasize core principles such as integrity, excellence, and innovation.',
        //             'options' => [
        //                 'class' => 'form-control',
        //                 'rows' => 3,
        //             ],
        //         ],
        //     ]) 
        //     ->setField([
        //         'id' => 'values_image1',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'mediaImage',
        //         'label' => __('Values Image 1'),
        //         'attributes' => [
        //             'name' => 'values_image1',
        //             'value' => null,
        //         ],
        //     ])
        //     ->setField([
        //         'id' => 'values_image2',
        //         'section_id' => 'opt-why-us-section',
        //         'type' => 'mediaImage',
        //         'label' => __('Values Image 2'),
        //         'attributes' => [
        //             'name' => 'values_image2',
        //             'value' => null,
        //         ],
        //     ]);


// =================Our Certification================

    // theme_option()->setSection([
    //         'title'      => 'Our Certification',
    //         'desc'       => 'Our Certification section on the homepage',
    //         'id'         => 'opt_certification_section',
    //         'icon'       => 'fa fa-certificate',
    //         'subsection' => true,
    //     ])

          
            
    //          ->setField([
    //             'id' => 'our_certication',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'text',
    //             'label' => 'Name',
    //             'attributes' => [
    //                 'name' => 'our_certification_name',
    //                 'value' => 'Our Certification.',
    //                 'options' => [
    //                     'class' => 'form-control',
    //                 ],
    //                 ],
    //         ])
        
    //          ->setField([
    //             'id' => 'our_certification_heading',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'text',
    //             'label' => 'Heading',
    //             'attributes' => [
    //                 'name' => 'our_certification_heading',
    //                 'value' => 'Our Product Manufactured At International Standard, Plant Have All Certification Required To Match International Standard.',
    //                 'options' => [
    //                     'class' => 'form-control',
    //                 ],
    //                 ],
    //         ])
        

    //         ->setField([
    //             'id' => 'iso_certification',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('ISO Certification Image'),
    //             'attributes' => [
    //                 'name' => 'iso_certification_image',
    //                 'value' => null,
    //             ],
    //         ])
    //         ->setField([
    //             'id' => 'make_in_india_certification',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('Make In India Image'),
    //             'attributes' => [
    //                 'name' => 'make_in_india_image',
    //                 'value' => null,
    //             ],
    //         ])

      
    //         ->setField([
    //             'id' => 'who_certification',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('Who Certification'),
    //             'attributes' => [
    //                 'name' => 'who_certification_image',
    //                 'value' => null,
    //             ],
    //         ])
          
    //         ->setField([
    //             'id' => 'glp_certification',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('GLP Certification Image'),
    //             'attributes' => [
    //                 'name' => 'glp_certification',
    //                 'value' => null,
    //             ],
    //         ])
        
    //         ->setField([
    //             'id' => 'premium_quanlity',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('Premium Quality'),
    //             'attributes' => [
    //                 'name' => 'primium_quality_image',
    //                 'value' => null,
    //             ],
    //         ])
    //          ->setField([
    //             'id' => 'fssai',
    //             'section_id' => 'opt_certification_section',
    //             'type' => 'mediaImage',
    //             'label' => __('Fssai Image'),
    //             'attributes' => [
    //                 'name' => 'fssai_image',
    //                 'value' => null,
    //             ],
    //         ]);
            
        // ================Product Category
            
            
        // ==============Products
         theme_option()->setSection([
            'title'      => 'Our Products',
            'desc'       => 'Our Products section on the homepage',
            'id'         => 'opt_products_section',
            'icon'       => 'fa-solid fa-boxes-stacked',
            'subsection' => true,
        ])

             ->setField([
                'id' => 'our_product_heading',
                'section_id' => 'opt_products_section',
                'type' => 'text',
                'label' => 'Name',
                'attributes' => [
                    'name' => 'our_product_section_heading',
                    'value' => 'Our Products',
                    'options' => [
                        'class' => 'form-control',
                    ],
                    ],
            ])
        
             ->setField([
                'id' => 'our_product_description',
                'section_id' => 'opt_products_section',
                'type' => 'text',
                'label' => 'Heading',
                'attributes' => [
                    'name' => 'our_product_section_description',
                    'value' => 'Biobox Pharma, Incorporate a high-quality Products',
                    'options' => [
                        'class' => 'form-control',
                    ],
                    ],
            ]);
        

           
            
        // ===================Products End==========
        theme_option()->setSection([
            'title'      => 'Product Category',
            'desc'       => 'Product Category on homepage',
            'id'         => 'opt-product-category-section',
            'icon'       => 'fa fa-pills',
            'subsection' => true,
            
        ])

        ->setField([
            'id' => 'Product_Category_Name',
            'section_id' => 'opt-product-category-section',
            'type' => 'text',
            'label' => 'Name',
            'attributes' => [
                'name' => 'product_category_name',
                'value' => 'Product Categories',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
         ->setField([
            'id' => 'Product_Category_Heading',
            'section_id' => 'opt-product-category-section',
            'type' => 'textarea',
            'label' => 'Heading',
            'attributes' => [
                'name' => 'product_category_heading',
                // 
                // 'class' => 'form-control',
            ],
            'default_value' => 'From everyday health concerns to complex therapeutic needs, our product categories are designed to deliver trust and results. Covering General, Cardiac, Diabetic, Gynae, Ortho & more – we ensure complete care under one trusted name.',
        ]);
                 
        // ================Product Type
         
        theme_option()->setSection([
            'title'      => 'Product Type',
            'desc'       => 'Product Type on homepage',
            'id'         => 'opt-product-type-section',
            'icon'       => 'fa fa-pills',
            'subsection' => true,
            
        ])

        ->setField([
            'id' => 'Product_Type_Name',
            'section_id' => 'opt-product-type-section',
            'type' => 'text',
            'label' => 'Name',
            'attributes' => [
                'name' => 'product_type_name',
                'value' => 'Product Types',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
    
        ->setField([
            'id' => 'Product_Type_Heading',
            'section_id' => 'opt-product-type-section',
            'type' => 'textarea',
            'label' => 'Heading',
            'attributes' => [
                'name' => 'product_type_heading',
                'value' => 'Our Products Reflect Our Promise of Purity.Crafted with Care, Backed by Science. Trusted by Professionals, Preferred by Patients.',
                ],
            
        ]);
         
    
theme_option()
    ->setSection([
        'title'      => 'PCD Business Opportunity',
        'desc'       => 'Manage the content for the PCD Business Opportunity section',
        'id'         => 'opt-pcd-business-section',
        'icon'       => 'fa fa-briefcase',
        'subsection' => true,
    ])

    // Main Heading
    ->setField([
        'id'         => 'pcd_business_heading',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'text',
        'label'      => __('Main Heading'),
        'attributes' => [
            'name'  => 'pcd_business_heading',
            'value' => 'PCD Business Opportunity',
            'options' => [
                'class' => 'form-control',
            ],
        ],
    ])

    // Description
    ->setField([
        'id'         => 'pcd_business_description',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'textarea',
        'label'      => __('Description'),
        'attributes' => [
            'name'  => 'pcd_business_description',
            'value' => 'Partner with Biobox Pharma and unlock growth opportunities with our PCD Pharma Franchise. Get exclusive monopoly rights, premium quality products, and unmatched support to help you build a successful pharma business.',
            'options' => [
                'class' => 'form-control',
                'rows'  => 4,
            ],
        ],
    ])

    // Left Image
    ->setField([
        'id'         => 'pcd_business_image',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'mediaImage',
        'label'      => __('Left Side Image'),
        'attributes' => [
            'name'  => 'pcd_business_image',
            'value' => null,
        ],
    ])

    // Years of Experience
    ->setField([
        'id'         => 'pcd_business_experience',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'text',
        'label'      => __('Years of Experience'),
        'attributes' => [
            'name'  => 'pcd_business_experience',
            'value' => '24+ Years of Experience',
            'options' => [
                'class' => 'form-control',
            ],
        ],
    ])

    // Patient Centered Care Title
    ->setField([
        'id'         => 'pcd_patient_title',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'text',
        'label'      => __('Patient Centered Care Title'),
        'attributes' => [
            'name'  => 'pcd_patient_title',
            'value' => 'Patient Centered Care',
            'options' => [
                'class' => 'form-control',
            ],
        ],
    ])

    // Patient Centered Care Description
    ->setField([
        'id'         => 'pcd_patient_desc',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'textarea',
        'label'      => __('Patient Centered Care Description'),
        'attributes' => [
            'name'  => 'pcd_patient_desc',
            'value' => 'We work day and night to solve the problems that can help them move forward for those who is seeking answers!',
            'options' => [
                'class' => 'form-control',
                'rows'  => 3,
            ],
        ],
    ])
    ->setField([
        'id'         => 'pcd_business_icon',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'mediaImage',
        'label'      => __('Patient Centered Care Icon'),
        'attributes' => [
            'name'  => 'pcd_business_icon',
            'value' => null,
        ],
    ])
    // Quality Improvement Title
    ->setField([
        'id'         => 'pcd_quality_title',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'text',
        'label'      => __('Quality Improvement Title'),
        'attributes' => [
            'name'  => 'pcd_quality_title',
            'value' => 'Quality Improvement',
            'options' => [
                'class' => 'form-control',
            ],
        ],
    ])

    // Quality Improvement Description
    ->setField([
        'id'         => 'pcd_quality_desc',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'textarea',
        'label'      => __('Quality Improvement Description'),
        'attributes' => [
            'name'  => 'pcd_quality_desc',
            'value' => 'Our team typically processes High Quality Standard Product Innovation.',
            'options' => [
                'class' => 'form-control',
                'rows'  => 3,
            ],
        ],
    ])
     ->setField([
        'id'         => 'pcd_quality_icon',
        'section_id' => 'opt-pcd-business-section',
        'type'       => 'mediaImage',
        'label'      => __('Quality Care Icon'),
        'attributes' => [
            'name'  => 'pcd_quality_icon',
            'value' => null,
        ],
    ]);
    
    
    // ===========SEO OPTION
    
    theme_option()
    ->setSection([
        'title'      => __('Products SEO & Banner Settings'),
        'desc'       => __('Manage SEO and banner settings for Products page'),
        'id'         => 'opt-products-seo-banner-section',
        'icon'       => 'fa fa-tags', // Icon for sidebar
        'subsection' => false,
    ])

    // Products SEO Title
    ->setField([
        'id'         => 'products_seo_title',
        'section_id' => 'opt-products-seo-banner-section',
        'type'       => 'text',
        'label'      => __('Products SEO Title'),
        'attributes' => [
            'name'  => 'products_seo_title',
            'value' => 'All Products',
            'options' => [
                'class' => 'form-control',
                'placeholder' => __('Enter Products SEO Title'),
            ],
        ],
    ])

    // Products SEO Description
    ->setField([
        'id'         => 'products_seo_description',
        'section_id' => 'opt-products-seo-banner-section',
        'type'       => 'textarea',
        'label'      => __('Products SEO Description'),
        'attributes' => [
            'name'  => 'products_seo_description',
            'value' => 'Explore our Wide Range of Products',
            'options' => [
                'class' => 'form-control',
                'rows' => 5,
                'placeholder' => __('Enter Products SEO Description'),
            ],
        ],
    ])

        // Products SEO Image
        ->setField([
            'id'         => 'products_seo_image',
            'section_id' => 'opt-products-seo-banner-section',
            'type'       => 'mediaImage',
            'label'      => __('Products SEO Image'),
            'attributes' => [
                'name'  => 'products_seo_image',
                'value' => null,
            ],
        ])
        
        ->setField([
        'id'         => 'products_banner_image',
        'section_id' => 'opt-products-seo-banner-section',
        'type'       => 'mediaImage',
        'label'      => __('Products Banner Image'),
        'attributes' => [
            'name'  => 'products_banner_image',
            'value' => null,
        ],
    ]);

// =============Product Type

  
    theme_option()
    ->setSection([
        'title'      => __('Product Types'),
        'desc'       => __('Product Types Heading'),
        'id'         => 'opt-products-type-section',
        'icon'       => 'fa fa-tags', // Icon for sidebar
        'subsection' => false,
    ])

    // Products SEO Title
    ->setField([
        'id'         => 'products_type_title',
        'section_id' => 'opt-products-type-section',
        'type'       => 'text',
        'label'      => __('Product Type Title'),
        'attributes' => [
            'name'  => 'products_types_title',
            'value' => 'Product Types',
            'options' => [
                'class' => 'form-control',
                'placeholder' => __('Enter Products Type Title'),
            ],
        ],
    ])

    // Products SEO Description
    ->setField([
        'id'         => 'product_types_description',
        'section_id' => 'opt-products-type-section',
        'type'       => 'textarea',
        'label'      => __('Product Types Description'),
        'attributes' => [
            'name'  => 'product_types_description',
            'value' => 'Our Products Reflect Our Promise of Purity.Crafted with Care, Backed by Science. Trusted by Professionals, Preferred by Patients.',
            'options' => [
                'class' => 'form-control',
                'rows' => 5,
                'placeholder' => __('Enter Product Types'),
            ],
        ],
    ]);
    
     // =====================
       
        theme_option()
            ->setSection([
                'title' => __('Hero Section About Page'),
                'desc' => __('Hero Section of About Page'),
                'id' => 'hero-section-about-page', // <-- Section ID as you requested
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])
        
            // Heading
            ->setField([
                'id' => 'hero_about_page_heading',
                'section_id' => 'hero-section-about-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'about_hero_heading',
                    'value' => 'About Us',
                    'options' => ['class' => 'form-control'],
                ],
            ])
        
         ->setField([
            'id'         => 'hero_about_page_banner',
            'section_id' => 'hero-section-about-page',
            'type'       => 'mediaImage',
            'label'      => __('About Page Banner'),
            'attributes' => [
                'name'  => 'hero_banner_about_page',
                'value' => null,
            ],
        ]);

        
// About Section Options
    theme_option()
        ->setSection([
            'title'      => __('Second Section About Page'),
            'desc'       => __('Manage content for the About Section'),
            'id'         => 'opt-second-section-about',
            'subsection' => true,
            'icon'       => 'fa fa-info-circle',
        ])
        ->setField([
            'id'        => 'about_section_welcome_text',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Welcome Text'),
            'attributes'=> [
                'name'  => 'about_welcome_text',
                'value' => 'WELCOME',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
      
        ->setField([
            'id'        => 'about_section_title',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Title'),
            'attributes'=> [
                'name'  => 'about_page_title',
                'value' => 'BioBox Pharma',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        ->setField([
            'id'        => 'about_description',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'textarea',
            'label'     => __('Main Description'),
            'attributes'=> [
                'name'  => 'about_page_description',
                'value' => 'BioBox Pharma is a leading pharmaceutical manufacturing company...',
                'options' => [
                    'class' => 'form-control',
                    'rows'  => 5,
                ],
            ],
        ])
          
        ->setField([
            'id'        => 'about_core_value_title',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Core Value Title'),
            'attributes'=> [
                'name'  => 'about_core_value_title',
                'value' => 'Our Core Value',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
       
        ->setField([
            'id'        => 'about_core_value_desc',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'textarea',
            'label'     => __('Core Value Description'),
            'attributes'=> [
                'name'  => 'about_core_value_desc',
                'value' => 'Integrity, Innovation, Quality, and Commitment to Healthcare Excellence',
                'options' => [
                    'class' => 'form-control',
                    'rows'  => 3,
                ],
            ],
        ])
        ->setField([
            'id'        => 'about_page_mission_title',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Mission Title'),
            'attributes'=> [
                'name'  => 'about_mission_title',
                'value' => 'Our Mission',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        ->setField([
            'id'        => 'about__page_mission_desc',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'textarea',
            'label'     => __('Mission Description'),
            'attributes'=> [
                'name'  => 'about_mission_desc',
                'value' => 'To deliver advanced pharmaceutical solutions with a focus on global healthcare improvement.',
                'options' => [
                    'class' => 'form-control',
                    'rows'  => 3,
                ],
            ],
        ])
      
        ->setField([
            'id'        => 'about_page_short_image',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'mediaImage',
            'label'     => __('short Image'),
            'attributes'=> [
                'name'  => 'about_short_image',
                'value' => null,
            ],
        ])
         ->setField([
            'id'        => 'about_page_large_image',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'mediaImage',
            'label'     => __('Large Image'),
            'attributes'=> [
                'name'  => 'about_large_image',
                'value' => null,
            ],
        ])
        ->setField([
            'id'        => 'about_button_page_text',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Button Text'),
            'attributes'=> [
                'name'  => 'about_button_text',
                'value' => 'More About',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ])
        ->setField([
            'id'        => 'about_button_page_link',
            'section_id'=> 'opt-second-section-about',
            'type'      => 'text',
            'label'     => __('Button Link'),
            'attributes'=> [
                'name'  => 'about_button_link',
                'value' => '/about-us',
                'options' => [
                    'class' => 'form-control',
                ],
            ],
        ]);
        
        // ==============Third Section
   
         theme_option()
            ->setSection([
                'title' => __('Meet Section About Page'),
                'desc' => __('Meet Section of About Page'),
                'id' => 'meet-section-about-page', // <-- Section ID as you requested
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])
        
            // Heading
            ->setField([
                'id' => 'meet_about_page_heading',
                'section_id' => 'meet-section-about-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'meet_about_heading',
                    'value' => 'Meet Our CEO',
                    'options' => ['class' => 'form-control'],
                ],
            ])
            
             ->setField([
                'id'         => 'ceo_name_about_page',
                'section_id' => 'meet-section-about-page',
                'type'       => 'text',
                'label'      => __('CEO Name'),
                'attributes' => [
                    'name'  => 'cio_name_about_page',
                    'value' => 'Mr. Gulshan Rawat',
                ],
            ])
        
            ->setField([
                'id'         => 'ceo_desc_about_page',
                'section_id' => 'meet-section-about-page',
                'type'       => 'textarea',
                'label'      => __('CEO Introduction '),
                'attributes' => [
                    'name'  => 'meet_desc_about_page',
                    'value' => 'BioBox, an ISO 9001-certified company, is led by Mr. Gulshan Rawat (Managing Director), who brings over 24 years of expertise in the pharmaceutical industry. Under his guidance, we have emerged as a prominent player in this highly competitive sector, driven by a commitment to quality and excellence in delivering the best products to our clients.


                        As a , our diverse product portfolio spans key therapeutic areas, including anti-infectives, nutritional supplements, gastrointestinal health, pain management,cardiovascular & diabetes care, dermatology, urology , and the central nervous system (CNS).',
                ],
            ])
         ->setField([
            'id'         => 'ceo_image_about_page',
            'section_id' => 'meet-section-about-page',
            'type'       => 'mediaImage',
            'label'      => __('CEO Picture'),
            'attributes' => [
                'name'  => 'ceo_image_about_page',
                'value' => null,
            ],
        ]);
        
//Fourth Section
         theme_option()
        ->setSection([
            'title'      => __('Why We Are Unique'),
            'desc'       => __('Manage Why We Are Unique Section'),
            'id'         => 'why-unique-section-about-page',
            'subsection' => true,
            'icon'       => 'fa fa-check-circle',
        ])
    
        // Section Heading
        // =============================
        
            ->setField([
                'id'         => 'why_unique_about_page',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('Why Unique Heading'),
                'attributes' => [
                    'name'  => 'why_unique_about_page',
                    'value' => 'Why We Are Unique',
                ],
            ])
            
            // First Key Points
            
    
            ->setField([
                'id'         => 'first_key__heading_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('First Key Heading'),
                'attributes' => [
                    'name'  => 'first_key_why_unique',
                    'value' => 'Certified Quality Assurance',
                ],
            ])
        
            // ++++++
            ->setField([
                'id'         => 'first_key_image_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'mediaImage',
                'label'      => __('First Key Image'),
                'attributes' => [
                    'name'  => 'first_image_why_unique',
                    'value' => null,
                ],
            ])
            // ++++
            ->setField([
                'id'         => 'first_key_value_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'textarea',
                'label'      => __('Firsth Key Description '),
                'attributes' => [
                    'name'  => 'first_value_why_unique',
                    'value' => 'We are an ISO 9001-certified company, committed to delivering superior pharmaceutical products that meet global standards.',
                ],
            ])
            
            //Second

            
            ->setField([
                'id'         => 'second_key__heading_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('Second Key Heading'),
                'attributes' => [
                    'name'  => 'second_key_why_unique',
                    'value' => 'Expert Leadership',
                ],
            ])
        

            ->setField([
                'id'         => 'second_key_value_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'textarea',
                'label'      => __('Second Key Description '),
                'attributes' => [
                    'name'  => 'second_value_why_unique',
                    'value' => 'Guided by Mr. Gulshan Rawat, a seasoned industry professional with over 24 years of experience.',
                ],
            ])
            // ++++++++++
          
                ->setField([
                    'id'         => 'second_key_image_why_unique',
                    'section_id' => 'why-unique-section-about-page',
                    'type'       => 'mediaImage',
                    'label'      => __('Second Key Image'),
                    'attributes' => [
                        'name'  => 'second_image_why_unique',
                        'value' => null,
                    ],
                ])
            // +++++++++++++
            // Third Key Points

            ->setField([
                'id'         => 'third_key__heading_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('Third Key Heading'),
                'attributes' => [
                    'name'  => 'third_key_why_unique',
                    'value' => 'Offering a diverse portfolio across key therapeutic areas, including anti-infectives, cardiovascular, CNS, and more',
                ],
            ])
        

            ->setField([
                'id'         => 'third_key_value_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'textarea',
                'label'      => __('Third Key Description '),
                'attributes' => [
                    'name'  => 'third_value_why_unique',
                    'value' => 'Advanced Manufacturing Facilities',
                ],
            ])
            // ===========
            ->setField([
                'id'         => 'third_key_image_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'mediaImage',
                'label'      => __('Third Key Image'),
                'attributes' => [
                    'name'  => 'third_image_why_unique',
                    'value' => null,
                ],
            ])
 
            
            // ===============
            // Fourtht Key Points

            ->setField([
                'id'         => 'fourth_key__heading_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('Fourth Key Heading'),
                'attributes' => [
                    'name'  => 'fourth_key_why_unique',
                    'value' => 'Advanced Manufacturing Facilities',
                ],
            ])
        

            ->setField([
                'id'         => 'fourth_key_value_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'textarea',
                'label'      => __('Fourth Key Description '),
                'attributes' => [
                    'name'  => 'fourth_value_why_unique',
                    'value' => 'Equipped with cutting-edge technology and stringent quality controls at our Himachal Pradesh facilities.',
                ],
            ])
            
            // ++++++++++
                ->setField([
                'id'         => 'fourth_key_image_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'mediaImage',
                'label'      => __('Fourth Key Image'),
                'attributes' => [
                    'name'  => 'fourth_image_why_unique',
                    'value' => null,
                ],
            ])
      
            // +++++++++++
            
            
             // Fifth Key Points

            ->setField([
                'id'         => 'fifth_key__heading_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'text',
                'label'      => __('Fitth Key Heading'),
                'attributes' => [
                    'name'  => 'fifth_key_why_unique',
                    'value' => 'Reliable Distribution & Support',
                ],
            ])
        

            ->setField([
                'id'         => 'fifth_key_value_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'textarea',
                'label'      => __('Key Description '),
                'attributes' => [
                    'name'  => 'fifth_value_why_unique',
                    'value' => 'Supported by a strong network of trusted distributors and healthcare professionals, ensuring seamless supply and customer satisfaction.',
                ],
            ])
            
            ->setField([
                'id'         => 'fifth_key_image_why_unique',
                'section_id' => 'why-unique-section-about-page',
                'type'       => 'mediaImage',
                'label'      => __('Fifth Key Image'),
                'attributes' => [
                    'name'  => 'fifth_image_why_unique',
                    'value' => null,
                ],
            ])       
        // ===============================
                     
        // First Image
        ->setField([
            'id'         => 'why_unique_image_1',
            'section_id' => 'why-unique-section-about-page',
            'type'       => 'mediaImage',
            'label'      => __('Top Right Image'),
            'attributes' => [
                'name'  => 'why_unique_image_1',
                'value' => '',
            ],
        ])
    
        // Second Image
        ->setField([
            'id'         => 'why_unique_image_2',
            'section_id' => 'why-unique-section-about-page',
            'type'       => 'mediaImage',
            'label'      => __('Bottom Right Image'),
            'attributes' => [
                'name'  => 'why_unique_image_2',
                'value' =>'',
            ],
        ]);

        

// ===========Fifth Section



theme_option()
    ->setSection([
        'title' => __('Benefits of Partner With Us'),
        'desc' => __('Manage content for the "Benefits of Partner With Us" section'),
        'id' => 'benefits_partner_section',
        'icon' => 'fa fa-handshake',
        'subsection' => true,
        'fields' => [
            // Section Heading
            [
                'id' => 'benefits_partner_heading',
                'type' => 'text',
                'label' => __('Section Heading'),
                'attributes' => [
                    'name' => 'benefits_partner_heading',
                    'value' => 'Benefits Of Partner With Us',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'benefits_partner_subheading',
                'type' => 'textarea',
                'label' => __('Section Description'),
                'attributes' => [
                    'name' => 'benefits_partner_subheading',
                    'value' => 'Partner with Biobox and enjoy exclusive monopoly rights, comprehensive marketing support, free gifts for doctors, and 24/7 customer assistance to boost your pharmaceutical business.',
                    'options' => ['class' => 'form-control', 'rows' => 3],
                ],
            ],

            // Benefit 1
            [
                'id' => 'benefit_1_image',
                'type' => 'mediaImage',
                'label' => __('Benefit 1 Image'),
                'attributes' => [
                    'name' => 'benefit_1_image',
                    'value' => null,
                ],
            ],
            [
                'id' => 'benefit_1_title',
                'type' => 'text',
                'label' => __('Benefit 1 Title'),
                'attributes' => [
                    'name' => 'benefit_1_title',
                    'value' => 'Monopoly Rights',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'benefit_1_desc',
                'type' => 'textarea',
                'label' => __('Benefit 1 Description'),
                'attributes' => [
                    'name' => 'benefit_1_desc',
                    'value' => 'Biobox Pharma offers exclusive monopoly rights, ensuring a competitive edge and unrestricted business growth in your territory.',
                    'options' => ['class' => 'form-control', 'rows' => 3],
                ],
            ],


            // Benefit 2
            [
                'id' => 'benefit_2_image',
                'type' => 'mediaImage',
                'label' => __('Benefit 2 Image'),
                'attributes' => [
                    'name' => 'benefit_2_image',
                    'value' => null,
                ],
            ],
            [
                'id' => 'benefit_2_title',
                'type' => 'text',
                'label' => __('Benefit 2 Title'),
                'attributes' => [
                    'name' => 'benefit_2_title',
                    'value' => 'Marketing Support',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'benefit_2_desc',
                'type' => 'textarea',
                'label' => __('Benefit 2 Description'),
                'attributes' => [
                    'name' => 'benefit_2_desc',
                    'value' => 'Biobox Pharma provides comprehensive marketing support, including promotional materials and strategies to help you grow your pharmaceutical business.',
                    'options' => ['class' => 'form-control', 'rows' => 3],
                ],
            ],

            // Benefit 3
            [
                'id' => 'benefit_3_image',
                'type' => 'mediaImage',
                'label' => __('Benefit 3 Image'),
                'attributes' => [
                    'name' => 'benefit_3_image',
                    'value' => null,
                ],
            ],
            [
                'id' => 'benefit_3_title',
                'type' => 'text',
                'label' => __('Benefit 3 Title'),
                'attributes' => [
                    'name' => 'benefit_3_title',
                    'value' => 'Free Gifts',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'benefit_3_desc',
                'type' => 'textarea',
                'label' => __('Benefit 3 Description'),
                'attributes' => [
                    'name' => 'benefit_3_desc',
                    'value' => 'Biobox Pharma offers free promotional gifts for doctors to strengthen brand recognition and build lasting professional relationships.',
                    'options' => ['class' => 'form-control', 'rows' => 3],
                ],
            ],

            // Benefit 4
            [
                'id' => 'benefit_4_image',
                'type' => 'mediaImage',
                'label' => __('Benefit 4 Image'),
                'attributes' => [
                    'name' => 'benefit_4_image',
                    'value' => null,
                ],
            ],
            [
                'id' => 'benefit_4_title',
                'type' => 'text',
                'label' => __('Benefit 4 Title'),
                'attributes' => [
                    'name' => 'benefit_4_title',
                    'value' => '24/7 Customer Support',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'benefit_4_desc',
                'type' => 'textarea',
                'label' => __('Benefit 4 Description'),
                'attributes' => [
                    'name' => 'benefit_4_desc',
                    'value' => 'Biobox Pharma provides 24/7 customer support, ensuring prompt assistance and seamless business operations anytime you need it.',
                    'options' => ['class' => 'form-control', 'rows' => 3],
                ],
            ],
        ],
    ]);


    // ==========Sixth Section
    

theme_option()
    ->setSection([
        'title' => __('Healthcare Innovation Section'),
        'desc' => __('Manage the content of the healthcare innovation section'),
        'id' => 'healthcare_innovation_section',
        'icon' => 'fa fa-hospital',
        'subsection' => true,
        'fields' => [
            [
                'id' => 'healthcare_innovation_heading',
                'type' => 'text',
                'label' => __('Top Heading'),
                'attributes' => [
                    'name' => 'healthcare_innovation_heading',
                    'value' => 'Innovating Healthcare With Over 2500 Premium Products.',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'healthcare_innovation_title',
                'type' => 'text',
                'label' => __('Main Title'),
                'attributes' => [
                    'name' => 'healthcare_innovation_title',
                    'value' => 'REVOLUTIONIZING HEALTHCARE',
                    'options' => ['class' => 'form-control'],
                ],
            ],
            [
                'id' => 'healthcare_innovation_description',
                'type' => 'textarea',
                'label' => __('Description'),
                'attributes' => [
                    'name' => 'healthcare_innovation_description',
                    'value' => 'At Biobox Pharma, we are redefining healthcare through cutting-edge innovation and unwavering excellence. Our commitment to advanced research and quality ensures superior solutions for a healthier future.',
                    'options' => ['class' => 'form-control', 'rows' => 4],
                ],
            ],
        ],
    ]);

    // ============Our Services Banner
    
      theme_option()
            ->setSection([
                'title' => __('Banner Section Service Page'),
                'desc' => __('Banner Section Service Page'),
                'id' => 'banner-section-services-page', 
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])
        
            // Heading
            ->setField([
                'id' => 'banner_heading-services-pag',
                'section_id' => 'banner-section-services-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'heading_service_section',
                    'value' => 'Our Services',
                    'options' => ['class' => 'form-control'],
                ],
            ])
              ->setField([
                'id' => 'sub_heading_section_services_page',
                'section_id' => 'banner-section-services-page',
                'type' => 'text',
                'label' => __('Sub Heading'),
                'attributes' => [
                    'name' => 'sub_heading_service_section',
                    'value' => 'We Specialize In Producing 1,500 Premium-Quality Products And Healthcare Solutions.',
                    'options' => ['class' => 'form-control'],
                ],
            ])
         ->setField([
            'id'         => 'image_section_services_page',
            'section_id' => 'banner-section-services-page',
            'type'       => 'mediaImage',
            'label'      => __('Service Page Banner'),
            'attributes' => [
                'name'  => 'image_banner_service_page',
                'value' => null,
            ],
        ]);
        
  // ============Our Services Banner
  
  

    theme_option()
        ->setSection([
            'title' => __('Franchise & Enquiry Section On Services'),
            'id' => 'franchise_enquiry_section',
            'desc' => __('Manage the content for the franchise and enquiry section'),
            'icon' => 'fa fa-info-circle',
        ])
        ->setField([
            'id' => 'franchise_image',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'mediaImage',
            'label' => __('Franchise Image'),
            'attributes' => [
                'name'  => 'franchise_image_1',
                'value' => null,
            ],
        ])
        ->setField([
            'id' => 'franchise_heading',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'text',
            'label' => __('Franchise Heading'),
            'attributes' => [
                'name'  => 'franchise_heading_1',
                'value' => null,
                'options' => ['class' => 'form-control'],
            ],
        ])
        ->setField([
            'id' => 'franchise_subheading',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'text',
            'label' => __('Franchise Subheading'),
            'attributes' => [
                'name'  => 'franchise_sub_heading_1',
                'value' => null,
                 'options' => ['class' => 'form-control'],
            ],
        ])
        ->setField([
            'id' => 'franchise_description',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'textarea',
            'label' => __('Franchise Description'),
            'attributes' => [
                'name'  => 'franchise_description_1',
                'value' => null,
                 'options' => ['class' => 'form-control'],
            ],
        ])
        ->setField([
            'id' => 'enquiry_image',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'mediaImage',
            'label' => __('Enquiry Image'),
            'attributes' => [
                'name'  => 'franchise_image_2',
                'value' => null,
                
            ],
        ])
        ->setField([
            'id' => 'enquiry_heading',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'text',
            'label' => __('Enquiry Heading'),
           'attributes' => [
                'name'  => 'franchise_heading_2',
                'value' => null,
                 'options' => ['class' => 'form-control'],
            ],
        ])
        ->setField([
            'id' => 'enquiry_subheading',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'text',
            'label' => __('Enquiry Subheading'),
            'attributes' => [
                'name'  => 'franchise_sub_heading_2',
                'value' => null,
                 'options' => ['class' => 'form-control'],
            ],
        ])
        ->setField([
            'id' => 'enquiry_description',
            'section_id' => 'franchise_enquiry_section',
            'type' => 'textarea',
            'label' => __('Enquiry Description'),
            'attributes' => [
                'name'  => 'franchise_description_2',
                'value' => null,
                 'options' => ['class' => 'form-control'],
            ],
        ]);

// ==============Contact Banner


 // ============Our Services Banner

      theme_option()
            ->setSection([
                'title' => __('Banner Section Contact Page'),
                'desc' => __('Banner Section Contact Page'),
                'id' => 'banner-section-contact-page', 
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])
        
            // Heading
            ->setField([
                'id' => 'banner_heading_contact_page',
                'section_id' => 'banner-section-contact-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'heading_contact_section',
                    'value' => 'Contact Us',
                    'options' => ['class' => 'form-control'],
                ],
            ])
             
         ->setField([
            'id'         => 'image_section_contact_page',
            'section_id' => 'banner-section-contact-page',
            'type'       => 'mediaImage',
            'label'      => __('Contact Page Banner'),
            'attributes' => [
                'name'  => 'image_banner_contact_page',
                'value' => null,
            ],
        ]);
        
        // ===============Second Section Contact Page

      theme_option()
            ->setSection([
                'title' => __('Map Section Contact Page'),
                'desc' => __('Map Section Contact Page'),
                'id' => 'map-section-contact-page', 
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])

            // Heading
            ->setField([
                'id' => 'registered_iframe_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Registered Address Iframe Link'),
                'attributes' => [
                    'name' => 'registered_iframe_contact_section',
                    'value' => 'https://maps.google.com/maps?q=pabhat&t=&z=13&ie=UTF8&iwloc=&output=embed',
                    'options' => ['class' => 'form-control'],
                ],
            ])
            ->setField([
                'id' => 'registered_heading_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Registered Address Heading'),
                'attributes' => [
                    'name' => 'registered_heading_contact_section',
                    'value' => 'Registered Address',
                    'options' => ['class' => 'form-control'],
                ],

            ])
              ->setField([
                'id' => 'registered_local_address_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Registered Address Heading'),
                'attributes' => [
                    'name' => 'registered_local_address_contact_section',
                    'value' => 'HB-234, Pabhat, Zirakpur, SAS Nagar Mohali.',
                    'options' => ['class' => 'form-control'],
                ],

            ])
            ->setField([
                'id' => 'registered_description_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Registered Address Description'),
                'attributes' => [
                    'name' => 'registered_address_contact_section',
                    'value' => 'Zirakpur, Mohali, India',
                    'options' => ['class' => 'form-control'],
                ],

        ])

           // Heading
            ->setField([
                'id' => 'admin_address_iframe_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Admin Address Iframe Link'),
                'attributes' => [
                    'name' => 'admin_iframe_contact_section',
                    'value' => 'https://www.google.com/maps/embed?pb=!1m22!1m12!1m3!1d109843.73773744499!2d76.73561985157353!3d30.644755311763365!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m7!3e6!4m3!3m2!1d30.6446336!2d76.81802239999999!4m1!2sHB%20NO.234%2CPabhat%2CZirakpur%20SAS%20Nagar(Mohali)!5e0!3m2!1sen!2sin!4v1756896332111!5m2!1sen!2sin',
                    'options' => ['class' => 'form-control'],
                ],
            ])
              ->setField([
                'id' => 'admin_address_heading_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Admin Address Heading'),
                'attributes' => [
                    'name' => 'admin_heading_contact_section',
                    'value' => 'Admin Address',
                    'options' => ['class' => 'form-control'],
                ],

            ])
            ->setField([
                'id' => 'admin_address_description_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Admin Address Local'),
                'attributes' => [
                    'name' => 'admin_local_address_contact_section',
                    'value' => 'Office 20, Paras Down Square Mall, Zirakpur, Punjab 140603',
                    'options' => ['class' => 'form-control'],
                ],

        ])
         ->setField([
                'id' => 'admin_city_state_country_contact_page',
                'section_id' => 'map-section-contact-page',
                'type' => 'text',
                'label' => __('Admin Address (City | State |Country)'),
                'attributes' => [
                    'name' => 'admin_address_contact_section',
                    'value' => 'Zirakpur, Mohali, India',
                    'options' => ['class' => 'form-control'],
                ],
        ]);
        
        // =====================CONTACT US THIRD SECTION START
        
        
          theme_option()
    
            ->setSection([
                'title' => __('Third Section Contact Page'),
                'desc' => __('Third Section Contact Page'),
                'id' => 'third-section-contact-page', 
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])

            ->setField([
                'id' => 'third_section_title_contact_page',
                'section_id' => 'third-section-contact-page',
                'type' => 'text',
                'label' => __('Title'),
                'attributes' => [
                    'name' => 'third_section_title_contact_page',
                    'value' => "We'd love to hear from you",
                    'options' => ['class' => 'form-control'],
                ],
            ])
              ->setField([
                'id' => 'third_section_heading_contact_page',
                'section_id' => 'third-section-contact-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'third_section_heading_contact_page',
                    'value' => 'Stay Connected',
                    'options' => ['class' => 'form-control'],
                ],

            ])
            ->setField([
                'id' => 'third_section_sub_heading_contact_page',
                'section_id' => 'third-section-contact-page',
                'type' => 'text',
                'label' => __('Sub Heading'),
                'attributes' => [
                    'name' => 'third_section_sub_heading_contact_page',
                    'value' => 'Contact us for PCD Pharma Franchise, Third-Party Manufacturing, and bulk orders of high-quality medicines. Partner with us for reliable and cost-effective pharmaceutical solutions!',
                    'options' => ['class' => 'form-control'],
                ]
            
        ]);
        
        
        
        
        
        
        // ================CONTACT US THIRD SECTION END============
        // ===============CALL US NOW====================
        
        
      theme_option()
    
            ->setSection([
                'title' => __('Call Us Today Section Our Product Page'),
                'desc' => __('Call Us Today Section Our Product Page'),
                'id' => 'call-us-today-section-page', 
                'subsection' => true,
                'icon' => 'fa fa-flask',
            ])

            ->setField([
                'id' => 'call_us_heading_page',
                'section_id' => 'call-us-today-section-page',
                'type' => 'text',
                'label' => __('Heading'),
                'attributes' => [
                    'name' => 'call_us_section',
                    'value' => 'https://maps.google.com/maps?q=zirakpur&t=&z=13&ie=UTF8&iwloc=&output=embed',
                    'options' => ['class' => 'form-control'],
                ],
            ])
              ->setField([
                'id' => 'call_us_sub_heading_page',
                'section_id' => 'call-us-today-section-page',
                'type' => 'text',
                'label' => __('Sub Heading'),
                'attributes' => [
                    'name' => 'sub_heading_section',
                    'value' => 'Admin Address',
                    'options' => ['class' => 'form-control'],
                ],

            ])
            // ===========
            
            ->setField([
                    'id'         => 'call_us_image_contact_page',
                    'section_id' => 'call-us-today-section-page',
                    'type'       => 'mediaImage',
                    'label'      => __('Call Us Background Banner'),
                    'attributes' => [
                        'name'  => 'call_us_image_section',
                        'value' => null,
                    ],
                ])
            // ===========
            ->setField([
                'id' => 'call_us_button_text_section_contact_page',
                'section_id' => 'call-us-today-section-page',
                'type' => 'text',
                'label' => __('Button Text'),
                'attributes' => [
                    'name' => 'call_us_button_text_section',
                    'value' => 'CALL US TODAY',
                    'options' => ['class' => 'form-control'],
                ], ])
            ->setField([
                'id' => 'call_us_button_link_section_contact_page',
                'section_id' => 'call-us-today-section-page',
                'type' => 'text',
                'label' => __('Button Link'),
                'attributes' => [
                    'name' => 'call_us_button_link_section',
                    'value' => '82638 85578',
                    'options' => ['class' => 'form-control'],
                ],
        ]);
});
