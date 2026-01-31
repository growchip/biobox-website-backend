<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Botble\Product\Models\Product;
use Botble\Block\Models\Block;
use Illuminate\Http\Request;
use Botble\ProductType\Models\Producttype;
use RvMedia;

class AboutController extends Controller
{
    
    public function getBanners()
    {
        
         $data = [];
        $data['heading'] = theme_option('about_hero_heading');
        $data['image'] = RvMedia::getImageUrl(theme_option('hero_banner_about_page'));
        
        return response()->json(['data' => $data]);
   
    }
    
   public function getAllMenus(): JsonResponse
{
    // Fetch the menus
    $menus = DB::table('menus')
        ->where('status', 'published')
         ->where('slug', 'main-menu')
        ->get();

    if (!$menus) {
        return response()->json([
            'message' => 'Menus not found',
        ], 404);
    }

    $menuItems = [];

    foreach ($menus as $menu) {
        $items = $this->getMenuNodes($menu->id, null);
        $menuItems[] = [
            'id' => $menu->id,
            'name' => $menu->name,
            'slug' => $menu->slug,
            'items' => $items,
        ];
    }

    $address = theme_option('address');
    $contactEmail = theme_option('contact_email');
    $contactNumber = theme_option('contact_phone');
    $logo = theme_option('logo');
    $logo = asset('/storage/'.$logo);
    return response()->json([
        
        
        'menus' => $menuItems,
        'logo' => $logo,
        'contact' => [
            'address' => $address,
            'email' => $contactEmail,
            'phone' => $contactNumber,
        ],
    ]);
}


    public function secondSection()
    {
        $data = [];
        $data['first_title'] = theme_option('about_welcome_text');
        $data['second_title'] = theme_option('about_page_title');
        $data['description'] = theme_option('about_page_description');
        $data['core_value_title'] = theme_option('about_core_value_title');
        $data['core_value_desc'] = theme_option('about_core_value_desc');
        $data['mission_title'] = theme_option('about_mission_title');
        $data['about_mission_desc'] = theme_option('about_mission_desc');
        $data['about_short_image'] = theme_option('about_short_image');
        $data['about_large_image'] = theme_option('about_large_image');
        $data['about_button_text'] = theme_option('about_button_text');
        $data['about_button_link'] = theme_option('about_button_link');

        // $data['core_value_title_1'] = theme_option('about_core_value_title_1');
        $data['core_value_desc_1'] = theme_option('about_core_value_desc_1');
        $data['mission_title_1'] = theme_option('mission_title');
        $data['about_mission_desc_1'] = theme_option('about_mission_desc');
        
        // aboutpage-second-section
        
         $block = Block::where('alias', 'aboutpage-second-section')->first();
            
            $custom_fields = json_decode($block->repeater_fields);
            
            $buttons = json_decode($block->button);
          
            $custom_data = $this->getValues($custom_fields);
            
          
            
        return response()->json(['data' => $data, 'features' => $custom_data]);
    }


    public function thirdSection()
    {
            $data = [];
            $data['heading'] = theme_option('meet_about_heading');
            $data['cio_name'] = theme_option('cio_name_about_page');
            $data['meet_desc'] = theme_option('meet_desc_about_page');
            $data['ceo_image'] =  theme_option('ceo_image_about_page');
            
         return response()->json(['data' => $data]);
    }


    public function fourthSection()
    {
        $data = [];

        return response()->json([
            'section_heading' => theme_option('why_unique_about_page'),
            'image' => asset('storage/'.theme_option('why_unique_image_1')),
            // Points Array
            'points' => [
                [
                    'title' => theme_option('first_key_why_unique'),
                    'description' => theme_option('first_value_why_unique'),
                    'icon_image' => asset('storage/'.theme_option('first_image_why_unique'))
                ],
                [
                    'title' => theme_option('second_key_why_unique'),
                    'description' => theme_option('second_value_why_unique'),
                    'icon_image' => asset('storage/'.theme_option('second_image_why_unique'))
                ],
                [
                    'title' => theme_option('third_key_why_unique'),
                    'description' => theme_option('third_value_why_unique'),
                    'icon_image' => asset('storage/'.theme_option('third_image_why_unique'))
                ],
                [
                    'title' => theme_option('fourth_key_why_unique'),
                    'description' => theme_option('fourth_value_why_unique'),
                    'icon_image' => asset('storage/'.theme_option('fourth_image_why_unique'))
                ],
                [
                    'title' => theme_option('fifth_key_why_unique'),
                    'description' => theme_option('fifth_value_why_unique'),
                    'icon_image' => asset('storage/'.theme_option('fifth_image_why_unique'))
                ],
            ],
        
            // Images with Different Keys
            // 'images' => [
            //     'image_1' =>theme_option('why_unique_image_1'),
            //     'image_2' => theme_option('why_unique_image_2'),
            // ],
        ]);
    }


 
    
    public function fifthSection()
    {
         $data = [];

        return response()->json([
        'section_heading' => theme_option('benefits_partner_heading'),
        'section_sub_heading' => theme_option('benefits_partner_subheading'),

        // Benefits - only title and description
        'benefits' => [
            [
                'image' => theme_option('benefit_1_image'),
                'title' => theme_option('benefit_1_title'),
                'description' => theme_option('benefit_1_desc'),
            ],
            [
                 'image' => theme_option('benefit_2_image'),
                'title' => theme_option('benefit_2_title'),
                'description' => theme_option('benefit_2_desc'),
            ],
            [
                'image' => theme_option('benefit_3_image'),
                'title' => theme_option('benefit_3_title'),
                'description' => theme_option('benefit_3_desc'),
            ],
            [
                 'image' => theme_option('benefit_4_image'),
                'title' => theme_option('benefit_4_title'),
                'description' => theme_option('benefit_4_desc'),
            ],
        ],

        // Images in different keys
       
    ]);
    }


 public function sixthSection(Request $request)
    {
        $data = [];
 
        $data['section_heading'] = theme_option('healthcare_innovation_heading');
        $data['section_sub_heading'] = theme_option('healthcare_innovation_title');
      
        $data['section_description'] = theme_option('healthcare_innovation_description');
        
        $query = Product::with('type');

        $perPage = $request->query('per_page', 10); 
    
        $products = $query->paginate($perPage);
        
       $data['products'] = $products->map(function($product){
           return [
                    'id'           => $product->id,
                    'title'        => $product->title ?? '',
                    'slug'         => $product->slug ?? '',
                    'composition'  => $product->combination ?? '',
                    'pack'         => $product->pack ?? ALU,
                    'mrp'          => $product->mrp ?? 0.00,
                    'image'        => $product->image ?? '',
                    'type'         => $product->type ? $product->type->title : null,
               ] ;
        });

        $perPage = $request->query('per_page', 10);
        
        // Paginate products directly
        $products = Product::with('categories', 'type')
                    ->paginate($perPage);

        return response()->json([
        'current_page' => $products->currentPage(),
        'last_page'    => $products->lastPage(),
        'per_page'     => $products->perPage(),
        'total'        => $products->total(),
        'data' => $data
        ]);
    }
    
    public function getAboutProducts()
    {
        $alias = 'aboutpage-our-products';
        $block = Block::where('alias', $alias)->first();

        $products = Product::where('status', 'published')->where('is_featured', 1)
                             ->with(['type', 'categories'])->get();

        if(!$products)
            {
                return response()->json([
                                'product' => (object)[], 
                                'success' => false,
                                'message' => 'No Product Found!',
                            ]);
            }
            $products =  $products->map(function($product){
                    return [
                            "title"       => $product->title ?? '',
                            "slug"        => $product->slug ?? '',
                            "desc"        => $product->desc ?? '',
                            "brand_name"  => $product->brand_name ?? '',
                            "combination" => $product->combination ?? '',
                            "image"       => asset('/storage/'.$product->image) ?? '',
                            "pack"        => $product->pack ?? '',
                            "mrp"         => $product->mrp ?? '',
                            "type"        => $product->type->title ?? '',
                        
                        ];
                }, $products);
        
                    

        return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ?  asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'product' => $products, 
            ]);
        
    }
    
    public function getValues($data){
        
          $data = (array) $data;
          $data = array_map(function($item){
            
              $item = (array)($item);
              return array_reduce($item, function($carry, $obj){
                 
                    if($obj->key === 'name' and $obj->key != "Member Image")
                    {
                        $carry['title'] = $obj->value ?? '';
                    }
              
                    if($obj->key === 'description')
                    {
                        $carry['description'] = $obj->value ?? '' ;
                    }
                    
                     
                    if($obj->key === 'image' )
                    {
                        $carry['icon'] = $obj->value ? asset('/storage/'.$obj->value) : '';
                    }
                    
                return $carry;
          }, []);
        }, $data);
        
        return $data;
    }
}
