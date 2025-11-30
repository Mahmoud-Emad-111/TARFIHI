<?php

namespace App\Http\Controllers\Api\V1\User;

use Illuminate\Http\Request;
use App\Models\Garden;
use App\Models\GardenMessage;
use App\Models\Admin\Category;
use App\Http\Controllers\Controller;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use App\Models\GardenFavourite;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Api\V1\User\StoreGardenRequest;
use App\Models\Admin\GardenImage;
use Illuminate\Support\Str;

class GardenController extends Controller
{
    public function gardenGet(Request $request)
    {
        $lang = $request->language ?? 'en';
        $default = language_const()::NOT_REMOVABLE;

        // Resolve authenticated user from request (support bearer token or 'token' param)
        $authUser = $request->user() ?: (auth()->check() ? auth()->user() : null);
        if (! $authUser) {
            $providedToken = $request->input('token') ?: $request->bearerToken();
            if (! empty($providedToken)) {
                try {
                    $pat = PersonalAccessToken::findToken($providedToken);
                    if ($pat && $pat->tokenable) {
                        $authUser = $pat->tokenable;
                    }
                } catch (\Exception $e) {
                    // ignore
                }
            }
        }

        $userFavIds = [];
        if ($authUser) {
            $userFavIds = GardenFavourite::where('user_id', $authUser->id)->where('status',1)->pluck('garden_id')->toArray();
        }

        $gardens = Garden::with('gardenImages','categories')->where('active',1)->where('special',0)->orderBy('id','desc')->get()->map(function($item) use ($lang, $default, $userFavIds) {
            $title = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;

            $images = $item->gardenImages->map(function($img){
                if (!empty($img->image)) {
                    return files_asset_path('garden-image') . '/' . $img->image;
                }
                return '';
            });

            return [
                'id' => $item->id ?? '',
                'title' => $title ?? '',
                'images' => $images ?? '',
                'address' => $address ?? '',
                'description' => $description ?? '',
                'country' => $item->country ?? '',
                'state' => $item->state ?? '',
                'ticket_price' => $item->ticket_price ?? 0,
                'is_favourite' => in_array($item->id, $userFavIds) ? 1 : 0,
                'created_at' => $item->created_at ?? '',
                'messages' => $item->gardenMessages()->where('type','rate')->where('visible',1)->get()->map(function($m) use ($lang, $default){
                    return [
                        'id' => $m->id,
                        'type' => $m->type,
                        'message' => $m->message,
                        'user' => $m->user?->fullname ?? '',
                        'created_at' => $m->created_at,
                    ];
                }),
            ];
        });

        $data = [
            'base_url' => url('/'),
            'default_image' => get_files_public_path('default'),
            'image_path' => files_asset_path('garden-image'),
            'garden' => $gardens,
        ];

        // TopGardnes: compute top 5 gardens by favorite count
        $topIds = GardenFavourite::select('garden_id', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('garden_id')
                    ->orderByDesc('cnt')
                    ->limit(5)
                    ->pluck('garden_id')
                    ->toArray();

        $topGardens = Garden::with('gardenImages','categories')->where('active',1)->whereIn('id', $topIds)->get()->map(function($item) use ($lang, $default, $userFavIds) {
            $title = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;

            $images = $item->gardenImages->map(function($img){
                if (!empty($img->image)) {
                    return files_asset_path('garden-image') . '/' . $img->image;
                }
                return '';
            });

            return [
                'id' => $item->id ?? '',
                'title' => $title ?? '',
                'images' => $images ?? '',
                'address' => $address ?? '',
                'description' => $description ?? '',
                'country' => $item->country ?? '',
                'state' => $item->state ?? '',
                'ticket_price' => $item->ticket_price ?? 0,
                'is_favourite' => in_array($item->id, $userFavIds) ? 1 : 0,
                'created_at' => $item->created_at ?? '',
                'updated_at' => $item->updated_at ?? '',
            ];
        });

        // Activites: all categories
        $activities = Category::where('status',1)->orderBy('id','asc')->get()->map(function($c){
            $cat = $c->api_data;
            if (is_array($cat) && !empty($cat['image'])) {
                $cat['image'] = files_asset_path('image-assets') . '/' . $cat['image'];
            } elseif (is_object($cat) && !empty($cat->image)) {
                $cat->image = files_asset_path('image-assets') . '/' . $cat->image;
            }
            return $cat;
        });

        // attach to response
        $data['TopGardnes'] = $topGardens;
        $data['Activites'] = $activities;

        // Include special gardens in the same response under `gardensSpeacil`
        $specialGardens = Garden::with('gardenImages','categories')->where('active',1)->where('special',1)->orderBy('id','desc')->get()->map(function($item) use ($lang, $default, $userFavIds) {
            $title = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;

            $images = $item->gardenImages->map(function($img){
                if (!empty($img->image)) {
                    return files_asset_path('garden-image') . '/' . $img->image;
                }
                return '';
            });

            return [
                'id' => $item->id ?? '',
                'title' => $title ?? '',
                'images' => $images ?? '',
                'address' => $address ?? '',
                'description' => $description ?? '',
                'country' => $item->country ?? '',
                'state' => $item->state ?? '',
                'ticket_price' => $item->ticket_price ?? 0,
                'is_favourite' => in_array($item->id, $userFavIds) ? 1 : 0,
                'created_at' => $item->created_at ?? '',
            ];
        });

        $data['gardensSpeacil'] = $specialGardens;

        $message = ['success' => [__('Garden Data Fetch Successful')]];
        return ApiResponse::success($message, $data);
    }

    /**
     * Return nearest gardens to given coordinates or to authenticated user's location.
     * Query params:
     *  - latitude (optional if user has saved location)
     *  - longitude (optional if user has saved location)
     *  - radius (optional km, default 50)
     *  - limit (optional, default 20)
     */
    public function nearby(Request $request)
    {
        $lat = $request->input('latitude');
        $lng = $request->input('longitude');

        // If no lat/lng in request, try to use authenticated user's coords
        if (empty($lat) || empty($lng)) {
            $authUser = $request->user() ?: (auth()->check() ? auth()->user() : null);
            if (! $authUser) {
                $providedToken = $request->input('token') ?: $request->bearerToken();
                if (! empty($providedToken)) {
                    try {
                        $pat = \Laravel\Sanctum\PersonalAccessToken::findToken($providedToken);
                        if ($pat && $pat->tokenable) {
                            $authUser = $pat->tokenable;
                        }
                    } catch (\Exception $e) {
                        // ignore
                    }
                }
            }

            if ($authUser && $authUser->latitude && $authUser->longitude) {
                $lat = $authUser->latitude;
                $lng = $authUser->longitude;
            }
        }

        if (empty($lat) || empty($lng)) {
            $message = ['error' => [__('Please provide latitude and longitude or ensure your profile has location')]];
            return ApiResponse::error($message, null, 400);
        }

        $radius = (float) ($request->input('radius', 50)); // km
        $limit = (int) ($request->input('limit', 20));

        // Haversine formula (distance in kilometers)
        $haversine = "(6371 * acos( cos(radians(?) ) * cos( radians( gardens.latitude ) ) * cos( radians( gardens.longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( gardens.latitude ) ) ) )";

        $bindings = [$lat, $lng, $lat];

        $query = Garden::selectRaw("gardens.*, {$haversine} AS distance", $bindings)
            ->with(['gardenImages','categories'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('active', 1)
            ->orderBy('distance', 'asc')
            ->limit($limit);

        $gardens = $query->get();

        $data = $gardens->map(function($garden) use ($lat, $lng) {
            $images = [];
            foreach ($garden->gardenImages as $img) {
                if (empty($img->image)) continue;
                if (preg_match('#^(https?:)?//#i', $img->image) || \Illuminate\Support\Str::startsWith($img->image, '/')) {
                    $images[] = $img->image;
                } else {
                    $images[] = rtrim(files_asset_path('garden-image'), '/') . '/' . ltrim($img->image, '/');
                }
            }

            $cats = []; foreach ($garden->categories as $cat) { $cats[] = ['id'=>$cat->id,'name'=>$cat->name ?? ($cat->title ?? null)]; }

            return [
                'id' => $garden->id,
                'name' => $garden->title_en ?? $garden->title_ar ?? $garden->title,
                'images' => $images,
                'categories' => $cats,
                'address' => $garden->address_en ?? $garden->address_ar ?? '',
                'country' => $garden->country ?? '',
                'city' => $garden->state ?? '',
                'latitude' => $garden->latitude ?? null,
                'longitude' => $garden->longitude ?? null,
                'distance_km' => round($garden->distance ?? 0, 3),
                'active' => (bool) $garden->active,
            ];
        })->toArray();

        $message = ['success' => [__('Nearby gardens fetched')]];
        return ApiResponse::success($message, ['gardens' => $data, 'requested_latitude' => (float)$lat, 'requested_longitude' => (float)$lng]);
    }

    /**
     * Return gardens marked as special
     */
    public function special(Request $request)
    {
        $lang = $request->language ?? 'en';
        $default = language_const()::NOT_REMOVABLE;

        $authUser = $request->user() ?: (auth()->check() ? auth()->user() : null);
        $userFavIds = [];
        if ($authUser) {
            $userFavIds = \App\Models\GardenFavourite::where('user_id', $authUser->id)->where('status',1)->pluck('garden_id')->toArray();
        }

        $gardens = Garden::with('gardenImages','categories')->where('active',1)->where('special',1)->orderBy('id','desc')->get()->map(function($item) use ($lang, $default, $userFavIds) {
            $title = $item->data?->language?->$lang->title ?? $item->data?->language?->$default->title;
            $address = $item->data?->language?->$lang->address ?? $item->data?->language?->$default->address;
            $description = $item->data?->language?->$lang->description ?? $item->data?->language?->$default->description;

            $images = $item->gardenImages->map(function($img){
                if (!empty($img->image)) {
                    return files_asset_path('garden-image') . '/' . $img->image;
                }
                return '';
            });

            return [
                'id' => $item->id ?? '',
                'title' => $title ?? '',
                'images' => $images ?? '',
                'address' => $address ?? '',
                'description' => $description ?? '',
                'country' => $item->country ?? '',
                'state' => $item->state ?? '',
                'ticket_price' => $item->ticket_price ?? 0,
                'is_favourite' => in_array($item->id, $userFavIds) ? 1 : 0,
                'created_at' => $item->created_at ?? '',
            ];
        });

        $data = [
            'base_url' => url('/'),
            'default_image' => get_files_public_path('default'),
            'image_path' => files_asset_path('garden-image'),
            'gardens' => $gardens,
        ];

        $message = ['success' => [__('Special gardens fetched')]];
        return ApiResponse::success($message, $data);
    }

    public function search(Request $request)
    {
        $q = $request->input('q', $request->input('name', ''));
        $q = trim($q);
        if (empty($q)) {
            $message = ['error' => [__('Please provide search query')]];
            return ApiResponse::error($message, null, 400);
        }

        $term = '%' . $q . '%';

        $gardens = Garden::with(['gardenImages', 'categories'])
            ->where('active', 1)
            ->where(function ($query) use ($term) {
                $query->where('title_en', 'like', $term)
                    ->orWhere('title_ar', 'like', $term)
                    ->orWhere('address_en', 'like', $term)
                    ->orWhere('address_ar', 'like', $term);
            })
            ->orderBy('id', 'desc')
            ->limit(50)
            ->get();

        $data = [];
        foreach ($gardens as $garden) {
            $images = [];
            foreach ($garden->gardenImages as $img) {
                $raw = $img->image;
                if (!$raw) continue;
                // If already a full URL or absolute path, keep as-is
                if (preg_match('#^(https?:)?//#i', $raw) || Str::startsWith($raw, '/')) {
                    $images[] = $raw;
                } else {
                    $images[] = rtrim(files_asset_path('garden-image'), '/') . '/' . ltrim($raw, '/');
                }
            }

            $cats = [];
            foreach ($garden->categories as $cat) {
                $cats[] = [
                    'id' => $cat->id,
                    'name' => $cat->name ?? ($cat->title ?? null),
                ];
            }

            $data[] = [
                'id' => $garden->id,
                'name' => $garden->title_en ?? $garden->title,
                'name_ar' => $garden->title_ar ?? null,
                'images' => $images,
                'categories' => $cats,
                'address' => $garden->address_en ?? $garden->address,
                'address_ar' => $garden->address_ar ?? null,
                'country' => $garden->country,
                'city' => $garden->state,
                'latitude' => $garden->latitude ?? null,
                'longitude' => $garden->longitude ?? null,
                'active' => (bool) $garden->active,
            ];
        }

        $message = ['success' => [__('Search results fetched')]];
        return ApiResponse::success($message, ['gardens' => $data]);
    }

    public function store(StoreGardenRequest $request)
    {
        // Resolve authenticated user (support bearer token or `token` param)
        $user = $request->user() ?: (auth()->check() ? auth()->user() : null);
        if (! $user) {
            $providedToken = $request->input('token') ?: $request->bearerToken();
            if (! empty($providedToken)) {
                try {
                    $pat = PersonalAccessToken::findToken($providedToken);
                    if ($pat && $pat->tokenable) {
                        $user = $pat->tokenable;
                    }
                } catch (\Exception $e) {
                    // ignore
                }
            }
        }

        if (! $user) {
            $message = ['error' => [__('Unauthorized')]];
            return ApiResponse::onlyError($message, 401);
        }

        $garden = Garden::create([
            'title_ar' => $request->input('name'),
            'title_en' => $request->input('name'),
            'address_ar' => $request->input('location'),
            'address_en' => $request->input('location'),
            'country' => $request->input('country') ?? null,
            // store incoming `city` value into the `state` column per request
            'state' => $request->input('city') ?? null,
            'latitude' => $request->input('latitude') ?? null,
            'longitude' => $request->input('longitude') ?? null,
            'user_id' => $user->id,
            'active' => 1,
        ]);

        // Activities / Categories: sync pivot if provided (UI calls these activities)
            if ($request->filled('activities')) {
                if (method_exists($garden, 'categories')) {
                    $garden->categories()->sync($request->input('activities'));
                }
            }

        $images_urls = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $save_path = get_files_path('garden-image');
            foreach ($files as $file) {
                $ext = $file->getClientOriginalExtension();
                $name = time() . '-' . uniqid() . '.' . $ext;
                try {
                    $file->move($save_path, $name);
                } catch (\Exception $e) {
                    continue;
                }

                GardenImage::create([
                    'garden_id' => $garden->id,
                    'image' => $name,
                ]);

                $images_urls[] = files_asset_path('garden-image') . '/' . $name;
            }
        }

        $data = [
            'id' => $garden->id,
            'title' => $garden->title_ar ?? $garden->title_en,
            'images' => $images_urls,
            'address' => $garden->address_ar ?? $garden->address_en,
            'country' => $garden->country ?? '',
            // return city value mapped from `state` column
            'city' => $garden->state ?? '',
            'state' => $garden->state ?? '',
            'latitude' => $garden->latitude ?? null,
            'longitude' => $garden->longitude ?? null,
            'is_favourite' => 0,
            'created_at' => $garden->created_at,
        ];

        $message = ['success' => [__('Garden created successfully')]];
        return ApiResponse::success($message, $data);
    }

    public function edit(Request $request)
    {
        $garden = Garden::with('gardenImages','categories')->where('id', $request->id)->first();
        if (!$garden) {
            $message = ['error' => [__('Garden Not Found')]];
            return ApiResponse::onlyError($message);
        }
        $lang = $request->language ?? 'en';
        $default = language_const()::NOT_REMOVABLE;

        // Resolve authenticated user from request or token (support bearer or `token` param)
        $authUser = $request->user() ?: (auth()->check() ? auth()->user() : null);
        if (! $authUser) {
            $providedToken = $request->input('token') ?: $request->bearerToken();
            if (! empty($providedToken)) {
                try {
                    $pat = \Laravel\Sanctum\PersonalAccessToken::findToken($providedToken);
                    if ($pat && $pat->tokenable) {
                        $authUser = $pat->tokenable;
                    }
                } catch (\Exception $e) {
                    // ignore
                }
            }
        }

        $title = $garden->data?->language?->$lang->title ?? $garden->data?->language?->$default->title;
        $address = $garden->data?->language?->$lang->address ?? $garden->data?->language?->$default->address;
        $language = $garden->data?->language;

        $images = $garden->gardenImages->map(function($image) {
            return [
                'id' => $image->id,
                'image' => !empty($image->image) ? files_asset_path('garden-image') . '/' . $image->image : '',
            ];
        });

        $data = [
            'id' => $garden->id ?? '',
            'title' => $title ?? '',
            'language' => $language ?? '',
            'images' => $images ?? '',
            'address' => $address ?? '',
            'categories' => $garden->categories->map(function($c){ return $c->api_data; }) ?? '',
            'ticket_price' => $garden->ticket_price ?? 0,
            'is_favourite' => (($authUser && \App\Models\GardenFavourite::where('user_id', $authUser->id)->where('garden_id', $garden->id)->where('status',1)->exists()) ? 1 : 0),
            'country' => $garden->country ?? '',
            'state' => $garden->state ?? '',
            'latitude' => $garden->latitude ?? null,
            'longitude' => $garden->longitude ?? null,
            'created_at' => $garden->created_at ?? '',
            'updated_at' => $garden->updated_at ?? '',
            'messages' => $garden->gardenMessages()->where('type','rate')->where('visible',1)->get()->map(function($m){
                return [
                    'id' => $m->id,
                    'type' => $m->type,
                    'message' => $m->message,
                    'user' => $m->user?->fullname ?? '',
                    'created_at' => $m->created_at,
                ];
            }),
        ];

        $message = ['success' => [__('Garden Data Fetch Successful')]];
        return ApiResponse::success($message, $data);
    }

    public function storeMessage(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'garden_id' => 'required|integer|exists:gardens,id',
            'type' => 'required|string|in:rate,complaint',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyError($error);
        }

        $data = $validator->validated();

        $msg = GardenMessage::create([
            'garden_id' => $data['garden_id'],
            'user_id' => auth()->check() ? auth()->id() : null,
            'type' => $data['type'],
            'message' => $data['message'],
            'visible' => ($data['type'] == 'rate') ? 1 : 0,
        ]);

        $message = ['success' => [__('Message sent successfully')]];
        return ApiResponse::onlySuccess($message);
    }
}
