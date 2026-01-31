<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Botble\Category\Models\Category;
use Botble\Block\Models\Block;
use Botble\Product\Models\Product;

use Botble\Contact\Models\Contact;
use Botble\ProductType\Models\Producttype;
use Illuminate\Support\Facades\Validator;
use RvMedia, DB;

class HomeController extends Controller
{

     public function heroSection(string $alias)
        {
            
            $block = Block::where('alias', $alias)->first();
            
            $custom_fields = json_decode($block->repeater_fields);
            
            $buttons = json_decode($block->button);
          
            $custom_data = $this->getValues($custom_fields);
            
            $members = array_map(function($item){
                return $item;
            },$custom_data);
            
            $buttons = $this->getValues($buttons);
    
    
            // Extract all images into a separate key
            $members = array_map(function($item) {
                $item = (array) $item;
                return [
                    'name'  => $item['name'],
                    'value' => $item['value'],
                    'image' => $item['image']
                ];
            }, $custom_data);
    
            // Now extract just the image URLs into a separate array
            
            $images = array_map(function($item) {
                return $item['image'];
            }, $custom_data);
        
            $banners = json_decode($block->member_images);
            
            $banners_arr = collect($this->getValues($banners));
    
            $banners_arr = $banners_arr->map(function ($data, $index) {
                $data['id'] = $index + 1;
                $data['image'] = $data['image']; // redundant but kept as in original
                return $data;
            });
            
            $images = array_filter($images, function($image) {
                return !empty($image);  // This will remove null, empty, and falsey values (e.g., '', null, false)
            });
                
            
             
            return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'years_label' => $block->years_label ?? '',
                    'years' => $block->years ?? '',
                    'tag' => $block->tag ?? '',
                    'link_image' => $block->image_2 ? asset('/storage/'.$block->image_2) : '',
                    'custom_fields'    =>  $custom_data[0]?? (object)[],
                     'buttons'      =>  $buttons,
                     'members_images' => array_values($images),
                     'banners' => $banners_arr,
                ]);
        } 


      public function aboutSection(string $alias)
        {
            $block = Block::where('alias', $alias)->first();
            
            $custom_fields = json_decode($block->repeater_fields);
            
            $buttons = json_decode($block->button);
          
            $custom_data = $this->getValues($custom_fields);
            
            $buttons_data = $this->getValues($buttons);   

                
            return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'button' => $buttons_data,
                    'custom_data' => $custom_data,
                     'images' => [
                            $block->image ? asset('/storage/'.$block->image) : '',
                            $block->image_2 ? asset('/storage/'.$block->image_2) : '',
                        ],
                    ]);
    }
      
    
      public function getStatistics()
        {
            $alias = 'homepage-statistics';
            $block = Block::where('alias', $alias)->first();
            
            $custom_fields = json_decode($block->repeater_fields);
         
            $custom_data = $this->getValues($custom_fields);
            
               $custom_data = collect($custom_data)->map(function ($item) {
                if (!empty($item['value'])) {
                    $item['label'] = $item['value'];
                }
                $item['suffix'] = '+';
                unset($item['image'], $item['value']);
                return $item;
            });

            return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'custom_data' => $custom_data,
                    ]);
    }

   

    public function getValues($data){
        
          $data = (array) $data;
          $data = array_map(function($item){
            
              $item = (array)($item);
              return array_reduce($item, function($carry, $obj){
                 
                    if($obj->key === 'name' and $obj->key != "Member Image")
                    {
                        $carry['name'] = $obj->value ?? '';
                    }
                    if($obj->key === 'description')
                    {
                        $carry['value'] = $obj->value ?? '';
                    }
                    if($obj->key === 'image' )
                    {
                        $carry['image'] = $obj->value ? asset('/storage/'.$obj->value) : '';
                    }
                     if($obj->key === 'variant')
                    {
                        $carry['variant'] = lcfirst($obj->value) ?? '';
                    }
                     if($obj->key === 'number')
                    {
                        $carry['number'] = $obj->value ?? 0 ;
                    }
                return $carry;
          }, []);
        }, $data);
        
        return $data;
    }


    
 public function productList(Request $request)
    {
        
       
        $section_heading = theme_option('our_product_section_heading');
        $section_description = theme_option('our_product_section_description');
        
        $category = $request->query('category'); 
        $perPage = $request->query('per_page', 10); 
    
        $query = Product::with(['categories', 'type']);

        if ($category) {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->where('title', $category); 
            });
        }

        $products = $query->paginate($perPage);
    
        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No products found for that category'
            ], 404);
        }

    // Map product data
    $data = $products->getCollection()->transform(function ($product) {
        return [
            'id'           => $product->id,
            'title'        => $product->title,
            'slug'         => $product->slug,
            'composition'  => $product->combination,
            'pack'         => $product->pack ?? ALU,
            'mrp'          => $product->mrp ?? 0.00,
            'image'        => $product->image,
            'type'         => $product->type ? $product->type->title : null,
        ];
    });

    // Add SEO & Banner data from theme options
    $allProducts = [
        'seo_title'       => theme_option('products_seo_title'),
        'seo_description' => theme_option('products_seo_description'),
        'seo_image'       => basename(theme_option('products_seo_image')) ? basename(theme_option('products_seo_image')) : null,
        'banner_image'    => basename(theme_option('products_banner_image')) ? basename(theme_option('products_banner_image')) : null,
    ];

    return response()->json([
        'success'       => true,
        'section_heading'  => $section_heading,
        'section_sub_heading' => $section_description,
        'current_page'  => $products->currentPage(),
        'last_page'     => $products->lastPage(),
        'per_page'      => $products->perPage(),
        'total'         => $products->total(),
        'allproducts'   => $allProducts,
       
        'products' => $data,
        'message'       => 'Products retrieved successfully'
    ]);
}

    public function productListBySlug(Request $request, $slug)
    {
    $category = Category::where('slug', $slug)->first();
  
    if (! $category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }

    $perPage = $request->query('per_page', 9);

    // Paginate products directly from the relationship
    $products = $category->products()
        ->with('type')
        ->paginate($perPage);

    if ($products->isEmpty()) {
        return response()->json([
            'success' => true,
            'message' => 'No products found for this category',
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
                'slug' => $category->slug,
                'short_description' => $category->short_desc,
                'seo_title'=> $category->seo_title,
            'seo_description' => $category->seo_description,
            'seo_image' => $category->seo_image,
            'banner_image' => $category->banner_image,
            ],
            'current_page' => $products->currentPage(),
            'last_page'    => $products->lastPage(),
            'per_page'     => $products->perPage(),
            'total'        => $products->total(),
            'data' => []
        ], 200);
    }

    $productList = $products->map(function ($p) {
        return [
            'id'    => $p->id,
            'title' => $p->title,
            'slug'  => $p->slug,
            'composition' => $p->combination,
            'pack' => $p->pack,
            'mrp'   => $p->mrp,
            'image' => $p->image,
            'type'  => $p->type ? $p->type->slug : null,
        ];
    })->values();

    return response()->json([
        'success'  => true,
        'category' => [
            'id'    => $category->id,
            'title' => $category->title,
            'short_description' => $category->short_desc,
            'slug'  => $category->slug,
            'seo_title'=> $category->seo_title,
            'seo_description' => $category->seo_description,
            'seo_image' => $category->seo_image,
            'banner_image' => $category->banner_image,
        ],
        'current_page' => $products->currentPage(),
        'last_page'    => $products->lastPage(),
        'per_page'     => $products->perPage(),
        'total'        => $products->total(),
        'products'     => $productList,
        'message'  => 'Products retrieved successfully'
    ]);
}




public function productListByTypeSlug(Request $request, $slug)
{
    
    $type = Producttype::where('slug', $slug)->first();
    
    if (!$type) {
        return response()->json([
            'success' => false,
            'message' => 'Product type not found'
        ], 404);
    }
    
 
    $products = Product::where('type_id', $type->id)
        ->with('categories', 'type')
        ->get();
        

    if ($products->isEmpty()) {
        return response()->json([
            'success' => true,
            'message' => 'No products found for this product type',
            'type' => [
                'heading' => theme_option('products_types_title'),
                'description' => theme_option('product_types_description'),
                'id' => $type->id,
                'title' => $type->title,
                'slug' => $type->slug,
                'short_description' => $type->short_desc,
                
                // 'seo_title'=> $type->seo_title,
            // 'seo_description' => $type->seo_description,
            // 'seo_image' => $type->seo_image,
            // 'banner_image' => $type->banner_image,
            ],
            
            'data' => []
        ], 200);
    }

    $productList = $products->map(function ($p) {
        return [
            'id'          => $p->id,
            'title'       => $p->title,
            'slug'        => $p->slug,
            'composition' => $p->combination,
            'pack'        => $p->pack,
            'mrp'         => $p->mrp,
            'image'       => $p->image,
            'type'        => $p->type ? $p->type->slug : null,
        ];
    })->values();
    
    
    return response()->json([
        'success' => true,
        
        'type'    => [
            'heading' => theme_option('products_types_title'),
            'description' => theme_option('product_types_description'),
            'id'    => $type->id,
            'title' => $type->title,
            'short_description' => $type->short_desc,
            'slug'  => $type->slug,
            'seo_title'=> $type->seo_title,
            'seo_description' => $type->seo_description,
            'seo_image' => $type->seo_image,
            'banner_image' => $type->banner_image,
        ],

        'data'    => $productList,
        'message' => 'Products retrieved successfully'
    ]);
}


  public function categoryList()
    {
        $alias = "homepage-product-categories";
        $block = Block::where('alias', $alias)->first();

        $categories = Category::where('slug', '<>', 'featured')->get();
        
        if ($categories->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No categories found'
            ], 404);
        }
    
   
        
        $categories = $categories->map(function ($cat) {
            return [
                'id' => $cat->id,
                'title' => $cat->title,
                'desc' => $cat->desc,
                'image' => asset('/storage/'.$cat->image) ?? '', // ✅ Added Image URL
                'icon_image' => asset('/storage/'.$cat->icon_image) ?? null, 
                'slug' => $cat->slug ?? null,
            ];
        });
        return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'data' => $categories,
                    'message' => 'Categories retrieved successfully'
          
        ]);

        
        // $categories = Category::where('slug', '<>', 'featured')->get();
    
        // if ($categories->isEmpty()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'No categories found'
        //     ], 404);
        // }
    
        // // Remove SEO & banner fields
        // $categories = $categories->map(function ($category) {
        //     return collect($category)->except([
        //         'slug',
        //         'desc',
        //         'short_desc','id','status', 'created_at', 'updated_at'
             
        //     ]);
        // });
    
        // return response()->json([
           
        //     'data' => $categories,
        //     'message' => 'Categories retrieved successfully'
        // ]);
    }




    public function productTypeList()
    {
        
         $alias = "homepage-product-type";
         
         $block = Block::where('alias', $alias)->first();
         
        
        
        $productTypeList = Producttype::whereNotNull('image')->get();
        
        if ($productTypeList->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No similar product-type found'
            ], 404);
        }
    
        $productTypeList = $productTypeList->map(function ($type) {
            return [
                'id' => $type->id,
                'title' => $type->title, 
                'image' => asset('/storage/'.$type->image) ?? null,
                'slug' => $type->slug ?? null,
            ];
        });
    
        return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'data' => $productTypeList,
        ]);
    }
      public function ourProductTypeList()
        {
            $productTypeList = Producttype::get();
        
            if ($productTypeList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No similar product-type found'
                ], 404);
            }
        
            $productTypeList = $productTypeList->map(function ($type) {
                return [
                    'id' => $type->id,
                    'title' => $type->title,
                    'slug' => $type->slug ?? null,
                ];
            });
        
            return response()->json([
                'success' => true,
                'data' => $productTypeList,
                'message' => 'Product Type Retrieved Successfully/'
            ]);
        
           
        }
        public function ourProductCategoryList()
        {
         
          
            // $categories = Category::whereHas('products')->where('slug', '<>', 'featured')->get();
            $categories = Category::whereHas('products', function ($query) {
                // Optional inner conditions on products, if needed
            }, '>=', 5)
            ->where('slug', '<>', 'featured')
            ->get();

    
        if ($categories->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No categories found'
            ], 404);
        }
      
        
        $categories = $categories->map(function ($cat) {
            return [
                'id' => $cat->id,
                'title' => $cat->title,
                'slug' => $cat->slug ?? null,
                'text_icon' => $cat->text_icon,
            ];
        });
        return response()->json([
            'success' => true,
            'data' => $categories,
            'message' => 'Categories retrieved successfully'
          
        ]);

        }
  
       public function whyChooseUs()
        {
           $alias = "homepage-core-values";
        
           $block = Block::where('alias', $alias)->first();
           
            // $buttons = json_decode($block->button);
           $custom_fields = json_decode($block->repeater_fields);
           
           $custom_data = $this->getValues($custom_fields);
           
           $logos = json_decode($block->member_images);
           
            $logos = $this->getValues($logos);
            $logos = array_map(function ($item) {
                        // add alt key if 'image' exists
                        if (!empty($item['image'])) {
                            $item['alt'] = $item['name'] ?? 'Image'; // you can adjust logic here
                        } else {
                            $item['alt'] = '';
                        }
                        return $item;
                    }, $logos);
                    
                    
            return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'logos' => $logos,
                    'custom_fields'    =>  $custom_data ?? (object)[],
                  
                     
                ]);
        
          
            
        }
                  

        public function ourCertifications()
            {
    
             $alias = "hompage-our-certification";
           
           $block = Block::where('alias', $alias)->first();
           
            
          $custom_fields = json_decode($block->repeater_fields);
          $custom_data = $this->getValues($custom_fields);
            
            
            return response()->json([
                    'alias' => $block->alias ?? '',
                    'section_name' => $block->section_name ?? '',
                    'image' => $block->image ? asset('/storage/'.$block->image) : '',
                    'section_name'  => $block->section_name ?? '',
                    'section_heading'  => $block->section_heading ?? '', 
                    'section_sub_heading' => $block->section_sub_heading ?? '',
                    'custom_fields'    =>  $custom_data ?? (object)[],
                ]);
     
               return response()->json([
                                'data' =>  $data,
                            ]);
                  
                    
                }
                
                
      public function pcdBusinessSection()
            { 
                $alias = "homepage-pcd-business";
               
               $block = Block::where('alias', $alias)->first();
               
                
                $custom_fields = json_decode($block->repeater_fields);
                $custom_data = $this->getValues($custom_fields);
                
                $button = json_decode($block->button);
                $buttons = $this->getValues($button);
                
                $multiple_images = json_decode($block->member_images);
                $member_images = $this->getValues($multiple_images);
    
                // Now extract just the image URLs into a separate array
                $images = array_map(function($item) {
                    return $item['image'];
                }, $member_images);
            
                $images = array_filter($images, function($image) {
                    return !empty($image);  // This will remove null, empty, and falsey values (e.g., '', null, false)
                });
                
              
                $trustedBy = [];
                if (isset($custom_data[2])) {
                    $trustedBy = $custom_data[2];
                }
                
                // Step 2: Unset the object at index 1
                unset($custom_data[2]);
               
                return response()->json([
                            'alias' => $block->alias ?? '',
                            'section_name' => $block->section_name ?? '',
                            'image' => $block->image ? asset('/storage/'.$block->image) : '',
                            'section_name'  => $block->section_name ?? '',
                            'section_heading'  => $block->section_heading ?? '', 
                            'section_sub_heading' => $block->section_sub_heading ?? '',
                            'years_label' => $block->years_label ?? '',
                            'years' => $block->years ?? '',
                            'tag' => $block->tag ?? '',
                            'data' =>  $custom_data,
                            'button' => $buttons,
                            'trusted_by' => $trustedBy,
                            'images' => $images,
                             
                                ]);            
        }
    

    
          public function getFaq()
            { 
                $alias = "homepage-faq";
               
               $block = Block::where('alias', $alias)->first();
               
                
                $custom_fields = json_decode($block->repeater_fields);
                $custom_data = $this->getValues($custom_fields);
                
                $button = json_decode($block->button);
                //  return response()->json(['button' => var_dump($button)]);
                $buttons = $this->getValues($button);
         
               
                return response()->json([
                            'alias' => $block->alias ?? '',
                            'section_name' => $block->section_name ?? '',
                            'image' => $block->image ? asset('/storage/'.$block->image) : '',
                            'section_name'  => $block->section_name ?? '',
                            'section_heading'  => $block->section_heading ?? '', 
                            'section_sub_heading' => $block->section_sub_heading ?? '',
                            'tag' => $block->tag ?? '',
                            'data' =>  $custom_data,
                            'button' => $buttons,
                           
              
                             
                                ]);            
        }
            
  
          public function getTestimonial()
            { 
                $alias = "homepage-our-testimonials";
               
               $block = Block::where('alias', $alias)->first();
               
                
                $custom_fields = json_decode($block->repeater_fields);
                $custom_data = $this->getValues($custom_fields);
        
         
               
                return response()->json([
                            'alias' => $block->alias ?? '',
                            'section_name' => $block->section_name ?? '',
                            'image' => $block->image ? asset('/storage/'.$block->image) : '',
                            'section_name'  => $block->section_name ?? '',
                            'section_heading'  => $block->section_heading ?? '', 
                            'section_sub_heading' => $block->section_sub_heading ?? '',
                            'tag' => $block->tag ?? '',
                            'data' =>  $custom_data,

                                ]);            
        }
  
  // ============================
          public function getBlogs()
            { 
                $alias = "homepage-our-blogs";
               
               $block = Block::where('alias', $alias)->first();
  
                // $custom_fields = json_decode($block->repeater_fields);
                // $custom_data = $this->getValues($custom_fields);
                $custom_data = DB::table('posts')
                                         ->select('name', 'image', 'is_featured')
                                        ->where('is_featured', 1)
                                        ->orderBy('is_featured', 'desc')
                                        ->get()
                                        ->map(function ($item) {
                                            $item->image_url = asset('storage/' . $item->image);
                                            return $item;
                                        });
                                
                                
                return response()->json([
                            'alias' => $block->alias ?? '',
                            'section_name' => $block->section_name ?? '',
                            'image' => $block->image ? asset('/storage/'.$block->image) : '',
                            'section_name'  => $block->section_name ?? '',
                            'section_heading'  => $block->section_heading ?? '', 
                            'section_sub_heading' => $block->section_sub_heading ?? '',
                            'tag' => $block->tag ?? '',
                            'data' =>  $custom_data,

                                ]);            
        }
        
        

          public function getOurProducts()
            { 
                $alias = "homepage-our-products";
               
               $block = Block::where('alias', $alias)->first();
             
                return response()->json([
                            'alias' => $block->alias ?? '',
                            'section_name' => $block->section_name ?? '',
                            'image' => $block->image ? asset('/storage/'.$block->image) : '',
                            'section_name'  => $block->section_name ?? '',
                            'section_heading'  => $block->section_heading ?? '', 
                            'section_sub_heading' => $block->section_sub_heading ?? '',
                            'tag' => $block->tag ?? '',

                                ]);            
        }
  

        public function getOurProductsByCategories1($categorySlug)
            { 
                         
             $product_categories = Category::select('id', 'title', 'slug')
                                    ->whereIn('slug', ['general', 'gastro', 'ent', 'derma', 'Antibiotics'])
                                    ->get();
            
            // Step 2: Extract slugs (or IDs)
            $categorySlugs = $product_categories->pluck('id')->toArray();
            
            if($categorySlugs){
                 $product_ids = DB::table('product_category_product')->whereIn([$categorySlugs])->pluck('product_id');
            
            }
            if($product_ids)
            // // Step 3: Get products that belong to these categories
            {
                $products = Product::whereIn('id', $product_ids)->get();
            }
                
                if(!$products)
                {
                     return response()->json([
                                'product' => (object)[], 
                                'success' => false,
                                'message' => 'No Product Found!',
                            ]);
                }
                $products =   $products->map(function($product){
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
                            "category"    => $product->categories->pluck('title')->implode(', '),
                        ];
                }, $products);
        
                    
            return response()->json([
                    'product' => $products, 
                    'product_categories' => $product_categories,
                        'success' => true,
                        'message' => 'Product retrieved successfully!',
                        
                    ]);
                
                     
        }
 
        
        public function getOurProductsByCategories($categorySlug)
        {
            // Step 1: Get selected categories
            $product_categories = Category::select('id', 'title', 'slug')
                ->whereIn('slug', ['general', 'gastro', 'ent', 'derma', 'Antibiotics'])
                ->get();
        
            // Step 2: Extract category IDs
            $categoryIds = $product_categories->pluck('id')->toArray();
        
           
            
           $category_id =  Category::where('slug', $categorySlug)->pluck('id');
           
            // Step 3: Get product IDs linked to these categories
            $product_ids = [];
            if (!empty($category_id)) {
                $product_ids = DB::table('product_category_product')
                    ->where('product_category_id', $category_id)
                    ->pluck('product_id')
                    ->toArray();
            }
        
            // Step 4: Get the products that belong to those categories
            $products = collect();
            if (!empty($product_ids)) {
                $products = Product::with(['type', 'categories'])
                    ->whereIn('id', $product_ids)
                    // ->where('status', 'published')
                    // ->where('is_featured', 1)
                    ->get();
            }
        
            // Step 5: Handle no products found
            if ($products->isEmpty()) {
                return response()->json([
                    'product' => (object)[],
                    'success' => false,
                    'message' => 'No Product Found!',
                ]);
            }
        
            // Step 6: Format product data
            $formattedProducts = $products->map(function ($product) {
                return [
                    "title"       => $product->title ?? '',
                    "slug"        => $product->slug ?? '',
                    "desc"        => $product->desc ?? '',
                    "brand_name"  => $product->brand_name ?? '',
                    "combination" => $product->combination ?? '',
                    "image"       => $product->image ? asset('storage/' . $product->image) : '',
                    "pack"        => $product->pack ?? '',
                    "mrp"         => $product->mrp ?? '',
                    "type"        => $product->type->title ?? '',
                    "category"    => $product->categories->pluck('title')->implode(', '),
                ];
            });
        
            // Step 7: Return response
            return response()->json([
                'product' => $formattedProducts,
                'product_categories' => $product_categories,
                'success' => true,
                'message' => 'Product retrieved successfully!',
            ]);
        }
    // ==========================
    public function product_detail($slug)
    {
        
       $product = Product::where('slug', $slug)
                    ->where('status', 'published')
                    ->with(['type', 'categories'])
                    ->first(); 
        if(!$product)
        {
             return response()->json([
                    'product' => (object)[], 
                        'success' => false,
                        'message' => 'No Product Found!',
                    ]);
        }
        $filter_product = [
                        "title"       => $product->title,
                        "slug"        => $product->slug,
                        "desc"        => $product->desc,
                        "brand_name"  => $product->brand_name,
                        "combination" => $product->combination,
                        "image"       => $product->image,
                        "pack"        => $product->pack,
                        "mrp"         => $product->mrp,
                        "type"        => $product->type->title ?? null,
                        "category"    => $product->categories->pluck('title')->implode(', '),
                    ];
                    
        return response()->json([
                    'product' => (object) $filter_product, 
                        'success' => true,
                        'message' => 'Product retrieved successfully!',
                    ]);
        
    }
    
     public function product_enquiry(Request $request)
        {
    
            $validator = Validator::make($request->all(), [
                'name'     => 'required|max:255',
                'email'    => 'nullable|email|required_without:phone',
                'phone'    => 'nullable|numeric|required_without:email',
                'product_name'     => 'required|string',
                'message'  => 'required|string',
            ]);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->get()], 422);
            }
    
            $data = $request->only(['name', 'email', 'phone', 'product_name', 'message']); // Only needed fields
            
            $data['content'] = $data['message'];
            unset($data['message']);
            
            $contact = Contact::create($data);
            
            $data['message'] = $data['content'];
            unset($data['content']);
         
                      
            return response()->json([
                'message' => 'Enquiry Sent Successfully!',
                'data' => $data
                ]);
        }
        
        
    public function callUsNowSection()
    {
        $data['heading'] = theme_option('call_us_section');
        $data['sub_heading'] = theme_option('sub_heading_section');
        $data['button_text'] = theme_option('call_us_button_text_section');
        $data['button_link'] = theme_option('call_us_button_link_section');
        $data['image']  = asset('/storage/'.theme_option('call_us_image_section'));
                    
        return response()->json(['data' =>  $data ]);    
    }
   


     public function getProductsByCategoryType(Request $request, $slug1 = NULL, $slug2 = NULL)
    {

      // Request Pagination
        $perPage = $request->query('per_page', 9);
        
 

        $query = Product::query()->where('status', 'published');
        $type = null;
        $category = null;
    

        if ($slug1 && $slug2) {
            // Try to detect which is type and which is category
            $type = Producttype::where('slug', $slug1)->first();
            $category = Category::where('slug', $slug2)->first();
    
            if (!$type && !$category) {
                // Try swapping
                $type = Producttype::where('slug', $slug2)->first();
                $category = Category::where('slug', $slug1)->first();
            }
    
            if (!$type || !$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid category or product type.'
                ], 404);
            }
    
        } elseif ($slug1) {
            // Only one slug provided — check which model it belongs to
            $type = Producttype::where('slug', $slug1)->first();
            $category = Category::where('slug', $slug1)->first();
    
            if (!$type && !$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid category or product type.'
                ], 404);
            }
        }

        if ($category) {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->where('product_category_id', $category->id);
            });
        }
    
        // Apply type filter
        if ($type) {
            $query->where('type_id', $type->id);
        }
      
        $query->with(['type']);
        
        // Paginate results
        $products = $query->paginate($perPage);
        
        
         $data = $products->map(function($product){
                
                return [
                          "title"=> $product->title,
                          "slug" => $product->slug,
                          "composition" => $product->composition,
                          "pack"=> $product->pack,
                          "mrp" => $product->mrp,
                          "image" => $product->image,
                           "type" => $product->type->title,
                      ];
            });

        return response()->json([
            'success' => true,
            'current_page'  => $products->currentPage(),
            'last_page'     => $products->lastPage(),
            'per_page'      => $products->perPage(),
            'total'         => $products->total(),
            'category' => $category ? $category->slug : '',
            'type' => $type ? $type->slug : '',
            'products' => $data,
        ]);

    }
    
    public function subscription(Request $request)
    {
         $validator = Validator::make($request->all(), [
                'email'    => 'nullable|email',
            ]);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->get()], 422);
            }
            
            try{
                 return response()->json(['message' => "You will get latest details!"]);
            }catch(Exception $e){
                return response()->json(['message' => $e->getMessage()]);   
            }
           
            
    }
    

    
}
