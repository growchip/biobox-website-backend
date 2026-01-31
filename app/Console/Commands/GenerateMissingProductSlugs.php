<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Botble\Product\Models\Product;
use Illuminate\Support\Str;
use Botble\Slug\Repositories\Interfaces\SlugInterface;
use Botble\Slug\Facades\SlugHelper;
use Illuminate\Support\Facades\Log;
class GenerateMissingProductSlugs extends Command
{
    protected $signature = 'products:generate-missing-slugs';
    protected $description = 'Generate slugs for products that are missing them';

   
    public function handle()
    {
        $products = Product::all();
        Log::info(['GenerateMissingProductSlugs Products List',$products ]);
        foreach ($products as $product) {
            $slugExists = SlugHelper::getSlug($product, SlugHelper::getPrefix(Product::class));
            Log::info([' slugExists GenerateMissingProductSlugs Products List',$products ]);
            if (!$slugExists) {
                $slug = Str::slug($product->name);
                $originalSlug = $slug;
                $counter = 1;
                Log::info([' 33slugExists GenerateMissingProductSlugs Products List',$products ]);
                while (SlugHelper::getSlug($slug, SlugHelper::getPrefix(Product::class))) {
                            Log::info("Checking slug for product: {$product->name}, Exists: " . ($slugExists ? 'Yes' : 'No'));

                    $slug = "{$originalSlug}-{$counter}";
                    $counter++;
                }
                Log::info(['44 slugExists GenerateMissingProductSlugs Products List',$products ]);
                app(SlugInterface::class)->createOrUpdate([
                    'reference_type' => Product::class,
                    'reference_id'   => $product->id,
                    'key'            => $slug,
                    'prefix'         => SlugHelper::getPrefix(Product::class),
                ]);
    Log::info(['554 slugExists GenerateMissingProductSlugs Products List',$products ]);
                $this->info("Slug created for product: {$product->name}");
            }
        }
    
        $this->info('✅ All missing slugs generated.');
    }
}


// <?php

// namespace App\Console\Commands;

// use Illuminate\Console\Command;

// class GenerateMissingProductSlugs extends Command
// {
//     /**
//      * The name and signature of the console command.
//      *
//      * @var string
//      */
//     protected $signature = 'app:generate-missing-product-slugs';

//     /**
//      * The console command description.
//      *
//      * @var string
//      */
//     protected $description = 'Command description';

//     /**
//      * Execute the console command.
//      */
//     public function handle()
//     {
//         //
//     }
// }
