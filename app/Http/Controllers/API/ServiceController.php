<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Botble\Product\Models\Product;
use Illuminate\Http\Request;
use Botble\ProductType\Models\Producttype;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Botble\Block\Models\Block;
use App\Mail\ContactFormMail;
use RvMedia;

class ServiceController extends Controller
{
    
    public function getBanners()
    {
        $block = Block::where('alias', 'servicepage-banner-section')->first();
        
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
    
        $data = [];
                        $data['franchise_image'] = asset('/storage/'.theme_option('franchise_image_1'));
                        $data['franchise_heading'] = theme_option('franchise_heading_1');
                        $data['franchise_sub_heading'] = theme_option('franchise_sub_heading_1');
                        $data['description'] = theme_option('franchise_description_1');
                   
                    
            
                        $data['enquiry_image'] = asset('/storage/'.theme_option('franchise_image_2'));
                        $data['enquiry_heading'] = theme_option('franchise_heading_2');
                        $data['enquiry_sub_heading'] = theme_option('franchise_sub_heading_2');
                        $data['enquiry_description'] = theme_option('franchise_description_2');
                      
        return response()->json(['data' => $data]);
    }


    public function enquiry_form(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|max:255',
            'email'    => 'nullable|email|required_without:phone',
            'phone'    => 'nullable|numeric|required_without:email',
            'city'     => 'required|string',
            'state'    => 'required|string',
            'message'  => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->get()], 422);
        }
        
        $data = $request->all();

        // try {
               
                // Mail::raw(
                //     "New Contact Form Submission\n\n" .
                //     "Name: {$data['name']}\n" .
                //     "Email: " . ($data['email'] ?? 'N/A') . "\n" .
                //     "Phone: " . ($data['phone'] ?? 'N/A') . "\n" .
                //     "City: {$data['city']}\n" .
                //     "State: {$data['state']}\n" .
                //     "Message: {$data['message']}",
                //         function ($message) {
                //             $message->to('wh.poonam@gmail.com')
                //                     ->subject('New Enquiry Form Submission');
                //         }
                //     );
                       
                //     return response()->json([
                //         'status'  => 'success',
                //         'message' => 'Form submitted successfully. Email sent!',
                //     ], 200);
            
                // } catch (\Exception $e) {
                //     return response()->json([
                //         'status'  => 'error',
                //         'message' => 'Form submitted but email failed to send',
                //         'debug'   => $e->getMessage(), // remove in production
                //     ], 500);
                // }
                  
        return response()->json([
            'message' => 'Enquiry Sent Successfully!',
            'data' => $data
            ]);
    }


   
}
