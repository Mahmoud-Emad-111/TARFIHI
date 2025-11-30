<?php

namespace App\Http\Controllers\Api\V1\User;

use Illuminate\Http\Request;
use App\Models\Garden;
use App\Models\GardenFavourite;
use App\Http\Controllers\Controller;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use Illuminate\Support\Facades\Auth;

class GardenFavoriteController extends Controller
{
    public function index(Request $request)
    {
        $lang = $request->language ?? 'en';
        $default = language_const()::NOT_REMOVABLE;

        if (! Auth::check()) {
            $message = ['error' => [__('First you need to login')]];
            return ApiResponse::onlyError($message);
        }

        $favorites = GardenFavourite::where('user_id', Auth::id())->where('status', 1)->get();
        $gardenIds = $favorites->pluck('garden_id');

        $gardens = Garden::with('gardenImages','categories')->where('active',1)->whereIn('id', $gardenIds)->orderBy('id','desc')->get()->map(function($item) use ($lang, $default) {
            $title = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description ?? '';

            $images = $item->gardenImages->map(function($img){
                if (!empty($img->image)) return files_asset_path('garden-image') . '/' . $img->image;
                return '';
            });

            // $categoryModel = $item->categories->first() ?? null;
            // $category = $categoryModel ? $categoryModel->api_data : null;
            // if ($category) {
            //     if (is_array($category) && !empty($category['image'])) {
            //         $category['image'] = files_asset_path('image-assets') . '/' . $category['image'];
            //     } elseif (is_object($category) && !empty($category->image)) {
            //         $category->image = files_asset_path('image-assets') . '/' . $category->image;
            //     }
            // }

            return [
                'id' => $item->id ?? '',
                'title' => $title ?? '',
                'images' => $images ?? '',
                'address' => $address ?? '',
                'description' => $description ?? '',
                'country' => $item->country ?? '',
                'state' => $item->state ?? '',
                // 'category' => $category ?? '',
                // 'created_at' => $item->created_at ?? '',
                // 'updated_at' => $item->updated_at ?? '',
            ];
        });

        $data = [
            'base_url' => url('/'),
            'default_image' => get_files_public_path('default'),
            'image_path' => files_asset_path('garden-image'),
            'gardens' => $gardens,
        ];

        $message = ['success' => [__('Garden Favorites Fetch Successful')]];
        return ApiResponse::success($message, $data);
    }

    public function favorite(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'garden_id' => 'required|integer|exists:gardens,id',
        ]);

        if ($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyError($error);
        }

        if (! Auth::check()) {
            $message = ['error' => [__('First you need to login')]];
            return ApiResponse::onlyError($message);
        }

        $garden_id = $request->garden_id;
        $favorite = GardenFavourite::where('user_id', Auth::id())->where('garden_id', $garden_id)->first();
        if ($favorite) {
            $favorite->delete();
            $message = ['success' => [__('Remove this garden from favorites')]];
            return ApiResponse::onlySuccess($message);
        }

        GardenFavourite::create([
            'user_id' => Auth::id(),
            'garden_id' => $garden_id,
            'status' => 1,
        ]);

        $message = ['success' => [__('Garden added to favorites')]];
        return ApiResponse::onlySuccess($message);
    }

    public function remove(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(),[
            'target' => 'required|integer',
        ]);
        $validated = $validator->validate();

        try{
            GardenFavourite::where('garden_id', $validated['target'])->delete();
        } catch (\Exception $e) {
            $message = ['error' => [__('Something went wrong! Please try again')]];
            return ApiResponse::onlyError($message);
        }

        $message = ['success' => [__('Garden deleted successfully!')]];
        return ApiResponse::onlySuccess($message);
    }

}
