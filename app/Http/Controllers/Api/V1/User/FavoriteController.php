<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use App\Models\Favourite;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\Admin\Property;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;

        // property
        $favorites = Favourite::where('status',1)->get();
        $propertyIds = $favorites->pluck('property_id'); // Extract property_id from each Favourite model


         // all property
         $property = Property::with(['propertyImage','floorProperty'])->where('status',1)->where('admin_permission',1)->where('user_permission',1)
         ->orderBy('id', 'desc')->whereIn('id', $propertyIds)
         ->get()
         ->map(function ($item) use ($lang, $default) {
             $title   = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
             $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
             $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;
             $country = $item->data?->language?->$lang->country ?? $item->data?->language?->$default->country;
             $city = $item->data?->language?->$lang->city ?? $item->data?->language?->$default->city;

             $images = $item->propertyImage->map(function ($image) {
                 return $image->image;
             });

             $ids = is_array($item->amenities) ? $item->amenities : explode(',', $item->amenities);

             $amenities = Amenity::whereIn('id', $ids)->get()->map(function ($item) use ($lang, $default) {
                 return [
                     'id' => $item->id,
                     'name' => $item->data?->language->$lang->name ?? $item->data?->language->$default->name,
                 ];
             });

             $floor_plan = $item->floorProperty->map(function ($floor) use ($lang, $default) {
                 return [
                     'title'     => $floor->data?->language?->$lang?->title ?? $floor->data?->language?->$default?->title,
                     'image'     => $floor->image ?? '',
                     'bedrooms'  => $floor->bedrooms ?? '',
                     'bathrooms' => $floor->bathrooms ?? '',
                 ];
             });

             $review = $item->PropertyReview->map(function ($item) {
                 return [
                     'name'   => $item->user->fullName ?? '',
                     'image'  => $item->user->image ?? '',
                     'review' => $item->review ?? '',
                     'rating' => $item->rating ?? '',
                 ];
             });

             if ($item->user_id) {
                $user_info = [
                    'image_path' => files_asset_path_basename("user-profile"),
                    'image' => $item->user->image ?? '',
                    'name'   => $item->user->fullName ?? '',
                    'phone' => $item->user->full_mobile ?? '',
                    'email' => $item->user->email ?? '',
                ];
            }else {
                $user_info = [
                    'image_path' => files_asset_path_basename("admin-profile"),
                    'image' => $item->admin->image ?? '',
                    'name'   => $item->admin->fullName ?? '',
                    'phone' => $item->admin->full_mobile ?? '',
                    'email' => $item->admin->email ?? '',
                ];
            }

             return [
                 'id'                       => $item->id ?? '',
                 'title'                    => $title ?? '',
                 'slug'                     => $item->slug ?? '',
                 'images'                   => $images??'',
                 'address'                  => $address ?? '',
                 'description'              => $description ?? '',
                 'country'                  => $country ?? '',
                 'city'                     => $city ?? '',
                 'category'                 => $item->categoryData?->api_data ?? '',
                 'subcategory'              => $item->subcategoryData?->data ?? '',
                 'user_id'                  => $item->user_id ?? '',
                 'admin_id'                 => $item->admin_id ?? '',
                 'type'                     => $item->type ?? '',
                 'qty'                      => $item->qty ?? '',
                 'area'                     => $item->area ?? '',
                 'per_sqft_price'           => $item->per_sqft_price ?? '',
                 'area_size'                => $item->area_size ?? '',
                 'size_prefix'              => $item->size_prefix ?? '',
                 'land_area'                => $item->land_area ?? '',
                 'land_area_side_postfix'   => $item->land_area_side_postfix ?? '',
                 'heating'                  => $item->heating ?? '',
                 'bathrooms_sqft'           => $item->bathrooms_sqft ?? '',
                 'garage_size'              => $item->garage_size ?? '',
                 'visual_tour'              => $item->visual_tour ?? '',
                 'price'                    => get_amount($item->price ?? ''),
                 'offer_price'              => get_amount($item->offer_price ?? ''),
                 'amenities'                => $amenities ?? '',
                 'sqft'                     => $item->sqft ?? '',
                 'bedrooms'                 => $item->bedrooms ?? '',
                 'bathrooms'                => $item->bathrooms ?? '',
                 'year_build'               => $item->year_build ?? '',
                 'garages'                  => $item->garages ?? '',
                 'status'                   => $item->status ?? '',
                 'map'                      => $item->map ?? '',
                 'room'                      => $item->rooms ?? '',
                 'property_attachment'      => $item->property_attachment ?? '',
                 'property_attachment_path' => url('/frontend/images/property-document'),
                 'view'                     => $item->view ?? '',
                 'book_appointment'         => $item->book_appointment ?? '',
                 'user_info'                => $user_info ?? '',
                 'created_at'               => $item->created_at ?? '',
                 'updated_at'               => $item->updated_at ?? '',
                 'floor_plan'               => $floor_plan,
                 'review'                   => $review,

             ];
         });


        $data = [
            'default_image' => get_files_public_path('default'),
            'image_path'    => get_files_public_path('property-image'),
            'base_currency'    => get_default_currency_symbol(),
            'property'          => $property,
        ];

        $message = ['success' => [__('Favorite worke  Property Data Fetch Successful')]];
        return ApiResponse::success($message, $data);

    }

    // favorite Add
    public function favorite(Request $request)
    {
        $property_id = $request->property_id;
        $property = Property::where('id', $property_id)->first();
        if (!$property) {
            $message = ['error' =>  [__('Oops! Target not found!')]];
            return ApiResponse::onlyError($message);
        }


        if (Auth::user()) {
            if ($property->user_id == auth()->user()->id) {
                $message = ['error' =>  [__('You can not add your own property')]];
                return ApiResponse::onlyError($message);
            }else {
                $favorite = Favourite::where('user_id', auth()->user()->id)->where('property_id', $property_id)->first();
                if ($favorite) {
                    $favorite->delete();
                    $message = ['success' =>  [__('Remove this property favorite list')]];
                    return ApiResponse::onlySuccess($message);
                }else {
                    Favourite::create([
                        'user_id'=> auth()->user()->id,
                        'property_id'=> $property_id,
                        'status'=> 1,
                    ]);
                }
            }

            $message = ['success' =>  [__('Property add to favorite list')]];
            return ApiResponse::onlySuccess($message);

        }else {
            $message = ['error' =>  [__('First you need to login')]];
            return ApiResponse::onlyError($message);
        }

    }


    public function remove(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        try{
            Favourite::where("property_id",$validated['target'])->delete();
        }catch(Exception $e) {

            $message = ['error' =>  [__('Something went wrong! Please try again')]];
            return ApiResponse::onlyError($message);
        }

        $message = ['success' =>  [__('Property deleted successfully!')]];
        return ApiResponse::onlySuccess($message);

    }
}
