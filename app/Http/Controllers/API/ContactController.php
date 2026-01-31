<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Botble\Product\Models\Product;
use Illuminate\Http\Request;
use Botble\Block\Models\Block;
use Botble\ProductType\Models\Producttype;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use RvMedia;

class ContactController extends Controller
{
    
    public function getBanners()
    {
        $block = Block::where('alias', 'contactpage-banner-section')->first();
  
        return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
         
        ]);
   
    }
    
     public function secondSection()
        {
            $register = []; $admin = []; $data = [];
            
           $data[] = [ 
                    'iframe' => theme_option('registered_iframe_contact_section'),
                    'heading' => theme_option('registered_heading_contact_section'),
                    'local_address' => theme_option('registered_local_address_contact_section'),
                    'address' =>  theme_option('registered_address_contact_section'),
                    ];
                 
            $data[] = [   
                    'iframe' => theme_option('admin_iframe_contact_section'),
                    'heading' => theme_option('admin_heading_contact_section'),
                    'local_address' => theme_option('admin_local_address_contact_section'),
                    'address' => theme_option('admin_address_contact_section'),
            ];
          
                                    
              
            return response()->json(['data' =>   $data]);                 
        }
        
      public function thirdSection()
        {
            
            $data['title'] = theme_option('third_section_title_contact_page');
            $data['heading'] = theme_option('third_section_heading_contact_page');
            $data['sub_heading'] = theme_option('third_section_sub_heading_contact_page');
            $data['company_iframe'] = theme_option('comapany_iframe'); 
            
           
            $data['site_description'] = theme_option('site_description');
            $data['address'] = theme_option('address');
            $data['contact_phone'] = theme_option('contact_phone');
            $data['contact_email'] = theme_option('contact_email');
      
        // Get raw social links JSON
        $social_icons = json_decode(theme_option('social_links', '[]'), true);

        $menu = [];

        if (!empty($social_icons)) {
            foreach ($social_icons as $iconGroup) {
                $name = null;
                $image = null;
                $url = null;
                // Loop inside each data group
                foreach ($iconGroup as $item) {
                //   return response()->json(['item' => $iconGroup]);
                    if ($item['key'] === 'name') {
                        $name = $item['value'];
                    }
                    if ($item['key'] === 'image') {
                        $image = $item['value'];
                    }
                     if ($item['key'] === 'url') {
                        $url = $item['value'];
                    }
                }

                // Add to final array only if name or image exists
                if ($name || $image || $url) {
                    $menu['social_icons'][] = [
                        'name'  => $name,
                        'image' => $image ? RvMedia::getImageUrl($image) : null,
                        'url'  => $url 
                    ];
                }
            }
        }
                        
            return response()->json(['data' =>  $data, 'menu' =>  $menu['social_icons']]);                 
        }
        

}
