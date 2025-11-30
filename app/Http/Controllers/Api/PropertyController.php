<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\Admin\Property;
use App\Models\Admin\SiteSections;
use App\Constants\SiteSectionConst;
use App\Http\Controllers\Controller;
use App\Models\Frontend\PropertyReview;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class PropertyController extends Controller
{
    public function properties(Request $request)
    {
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;

        $section_slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $banner_section = SiteSections::getData($section_slug)->first();

        $itemsData = [];
        foreach ($banner_section->value?->items ?? [] as $item) {
            $itemsData[] = [
                'title' => @$item->language?->$lang->title ?? @$item->language?->$default->title,
                'description' => @$item->language?->$lang->description ?? @$item->language?->$default->description,
                'image' => @$item->image,
            ];
        }


        // all property
        $property = Property::with(['propertyImage','floorProperty'])->where('status',1)->where('admin_permission',1)->where('user_permission',1)
            ->orderBy('id', 'desc')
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

                // category data and image URL (single source)
                $categoryModel = $item->categoryData ?? null;
                $category = $categoryModel ? $categoryModel->api_data : null;
                if ($category) {
                    if (is_array($category) && !empty($category['image'])) {
                        $category['image'] = files_asset_path('image-assets') . '/' . $category['image'];
                    } elseif (is_object($category) && !empty($category->image)) {
                        $category->image = files_asset_path('image-assets') . '/' . $category->image;
                    }
                }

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
                    'category'                 => [
                        [
                            'category_id' => $item->category_id ?? '',
                            'category'    => $category ?? '',
                        ]
                    ],
                    'subcategory'              => $item->subcategoryData->data ?? '',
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
                    'book_appointment'         => $item->book_appointment ?? '',
                    'view'                     => $item->view ?? '',
                    'user_info'                => $user_info,
                    'created_at'               => $item->created_at ?? '',
                    'updated_at'               => $item->updated_at ?? '',
                    'floor_plan'               => $floor_plan,
                    'review'                   => $review,

                ];
            });


         // featured property
         $featured = Property::with(['propertyImage','floorProperty'])->where('featured',1)->where('status',1)->where('admin_permission',1)->where('user_permission',1)
         ->orderBy('id', 'desc')
         ->get()->map(function ($item) use ($lang, $default) {

            $title   = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;
            $country = $item->data?->language?->$lang->country ?? $item->data?->language?->$default->country;
            $city = $item->data?->language?->$lang->city ?? $item->data?->language?->$default->city;

            $images = $item->propertyImage->map(function ($image) {
                return $image->image;
            });

                $categoryModel = $item->categoryData ?? null;
                $category = $categoryModel ? $categoryModel->api_data : null;
                if ($category) {
                    if (is_array($category) && !empty($category['image'])) {
                        $category['image'] = files_asset_path('image-assets') . '/' . $category['image'];
                    } elseif (is_object($category) && !empty($category->image)) {
                        $category->image = files_asset_path('image-assets') . '/' . $category->image;
                    }
                }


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
                'category'                 => [
                    [
                        'category_id' => $item->category_id ?? '',
                        'category'    => $category ?? '',
                    ]
                ],
                'subcategory'              => $item->subcategoryData->data ?? '',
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
                'room'                     => $item->rooms ?? '',
                'year_build'               => $item->year_build ?? '',
                'garages'                  => $item->garages ?? '',
                'status'                   => $item->status ?? '',
                'map'                      => $item->map ?? '',
                'property_attachment'      => $item->property_attachment ?? '',
                'property_attachment_path' => url('/frontend/images/property-document'),
                'book_appointment'         => $item->book_appointment ?? '',
                'view'                     => $item->view ?? '',
                'user_info'                => $user_info ?? '',
                'created_at'               => $item->created_at ?? '',
                'updated_at'               => $item->updated_at ?? '',
                'floor_plan'               => $floor_plan,
             ];
         });




        $data = [
            'base_url'  => url('/'),
            'default_image'  => get_files_public_path('default'),
            'image_path'     => get_files_public_path('property-image'),
            'banner_image'     => get_files_public_path('site-section'),
            'base_currency'  => get_default_currency_symbol(),
            'property'       => $property,
            'featured'       => $featured,
            'banner_section' => $itemsData
        ];

        $message = ['success' => [__('Property Data Fetch Successful')]];
        return ApiResponse::success($message, $data);
    }


    public function propertyRecentlyViewed(Request $request)
    {
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;

        $recently_viewed = [];
        $value = $request['properties'];
        if (!empty($value)) {
            // $recently_viewed = Property::with('propertyImage')->whereIn('slug', $value)->get();

            // featured property
             $recently_viewed = Property::with(['propertyImage','floorProperty'])->whereIn('slug', $value)->where('status',1)->where('admin_permission',1)->where('user_permission',1)
             ->orderBy('id', 'desc')
             ->get()->map(function ($item) use ($lang, $default) {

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
                    'category'                 => [
                        [
                            'category_id' => $item->category_id ?? '',
                            'category'    => $category ?? '',
                        ]
                    ],
                    'subcategory'              => $item->subcategoryData->data ?? '',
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
                    'room'                     => $item->rooms ?? '',
                    'year_build'               => $item->year_build ?? '',
                    'garages'                  => $item->garages ?? '',
                    'status'                   => $item->status ?? '',
                    'map'                      => $item->map ?? '',
                    'property_attachment'      => $item->property_attachment ?? '',
                    'property_attachment_path' => url('/frontend/images/property-document'),
                    'book_appointment'         => $item->book_appointment ?? '',
                    'view'                     => $item->view ?? '',
                    'user_info'                => $user_info ?? '',
                    'created_at'               => $item->created_at ?? '',
                    'updated_at'               => $item->updated_at ?? '',
                    'floor_plan'               => $floor_plan,
                 ];
             });
        }

        $data = [
            'base_url'  => url('/'),
            'default_image'  => get_files_public_path('default'),
            'image_path'     => get_files_public_path('property-image'),
            'banner_image'     => get_files_public_path('site-section'),
            'base_currency'  => get_default_currency_symbol(),
            'recently_viewed'       => $recently_viewed,
        ];

        $message = ['success' => [__('Property recently viewed updated successfully')]];
        return ApiResponse::success($message, $data);

    }




}
