<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Validation\Rules\Password;
use App\Providers\Admin\BasicSettingsProvider;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class ProfileController extends Controller
{
    public function profileInfo() {
        $user = auth()->guard("api")->user();

        $response_data = $user->only([
            'id',
            'firstname',
            'lastname',
            'username',
            'email',

            'phone',
            'image',
            'kyc_verified',
        ]);

        // return full image URL instead of raw filename
        $response_data['image'] = $user->userImage ?? ($response_data['image'] ?? '');

        $response_data['country']        = $user->address->country ?? "";
        $response_data['city']           = $user->address->city ?? "";
        $response_data['state']          = $user->address->state ?? "";
        $response_data['postal_code']    = $user->address->postal_code ?? "";
        $response_data['address']        = $user->address->address ?? "";
        $response_data['kyc']            = [
            'data'          => $user->kyc->data ?? [],
            'reject_reason' => $user->kyc->reject_reason ?? "",
        ];

        $image_paths = [
            'base_url'          => url("/"),
            'path_location'     => files_asset_path_basename("user-profile"),
            'default_image'     => files_asset_path_basename("profile-default"),
        ];

        $instructions = [
            'kyc_verified'      => "0: Default, 1: Approved, 2: Pending, 3:Rejected",
        ];

        return Response::success([__('Profile info fetch successfully!')],[
            'instructions'  => $instructions,
            'user_info'     => $response_data ,
            'image_paths'   => $image_paths,
            // 'countries'     => get_all_countries(['id','name','mobile_code']),
        ],200);
    }

public function profileInfoUpdate(Request $request)
{
    $validator = Validator::make($request->all(),[
        'firstname'     => "required|string|max:60",
        'lastname'      => "required|string|max:60",
        'country'       => "required|string|max:50",
        'phone_code'   => "nullable|string|max:20",
        'phone'        => "required|string|max:20",
        'state'         => "nullable|string|max:50",
        'city'          => "nullable|string|max:50",
        'postal_code'   => "nullable|numeric",
        'address'       => "nullable|string|max:250",
        'image'         => "nullable|image|mimes:jpg,png,svg,webp|max:10240",
    ]);

    if($validator->fails())
        return Response::error($validator->errors()->all(),[]);

    $validated = $validator->validated();



    // user
    $user = $request->user(); // ← بدل get_auth_guard()

    // رقم الموبايل موجود؟
    // if(User::whereNot('id',$user->id)->where("phone",$validated['phone'])->exists()) {
    //     return Response::error([__('Phone number already exists')],[],400);
    // }

    // // معالجة العنوان
    // $validated['address'] = [
    //     'country'       => $validated['country'],
    //     'state'         => $validated['state'] ?? "",
    //     'city'          => $validated['city'] ?? "",
    //     'postal_code'   => $validated['postal_code'] ?? "",
    //     'address'       => $validated['address'] ?? "",
    // ];

    // الصورة
    if($request->hasFile("image")) {
        $image = upload_file($validated['image'],'junk-files',$user->image);
        $upload_image = upload_files_from_path_dynamic([$image['dev_path']],'user-profile');
        delete_file($image['dev_path']);
        $validated['image']     = $upload_image;
    }

    try {
        $user->update($validated);
    } catch(Exception $e) {
        return Response::error([__("Something went wrong! Please try again")],[],500);
    }

    return Response::success([__('Profile successfully updated!')],[],200);
}

    public function updateLocation(Request $request)
    {
        // allow bearer token or token param fallback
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
            return ApiResponse::error(['error' => [__('Unauthorized')]], null, 401);
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error(['error' => $validator->errors()->all()], null, 422);
        }

        $data = $validator->validated();

        try {
            $user->update([
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
            ]);
        } catch (\Exception $e) {
            return ApiResponse::error(['error' => [__('Something went wrong! Please try again')]], null, 500);
        }

        return ApiResponse::success([__('Location updated successfully')], ['latitude' => $user->latitude, 'longitude' => $user->longitude], 200);
    }

public function profilePasswordUpdate(Request $request)
{
    // إعدادات الباسورد (لو عندك Secure Password)
    $basic_settings = BasicSettingsProvider::get();
    $password_rule = "required|string|min:6|confirmed";

    if ($basic_settings->secure_password) {
        $password_rule = [
            "required",
            \Illuminate\Validation\Rules\Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised(),
            "confirmed"
        ];
    }

    // التحقق من البيانات
    $validator = Validator::make($request->all(), [
        'current_password' => "required|string",
        'password'         => $password_rule,
    ]);

    if ($validator->fails()) {
        return ApiResponse::error($validator->errors()->all(), [], 422);
    }

    $validated = $validator->validated();

    // ✔️ تسجيل الدخول باستخدام Sanctum
    $user = $request->user();

    if (!$user) {
        return ApiResponse::error(['User not authenticated'], [], 401);
    }

    // فحص الباسورد الحالي
    if (!Hash::check($validated['current_password'], $user->password)) {
        return ApiResponse::error([__('Current password didn\'t match')], [], 400);
    }

    try {
        // تحديث الباسورد
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
    } catch (\Exception $e) {
        return ApiResponse::error([__('Something went wrong! Please try again')], [], 500);
    }

    return ApiResponse::success([__('Password successfully updated!')], [], 200);
}



 public function logout(Request $request)
{
    $user = Auth::guard('api')->user();

    if (!$user) {
        return Response::error(['Not authenticated'], [], 401);
    }

    $user->currentAccessToken()->delete();

    return Response::success([__('Logout success!')], [], 200);
}


      /**
     * Account Delete
     *
     * @method POST
     * @param Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
    */
    public function deleteAccount(Request $request){
        $user = Auth::guard(get_auth_guard())->user();
        if(!$user){
            $message = ['success' =>  [__('No user found')]];
            return Response::error($message, []);
        }

        try {
            $user->status            = 0;
            $user->deleted_at        = now();
            $user->save();
        } catch (\Throwable $th) {
            $message = ['success' =>  [__('Something went wrong! Please try again')]];
            return Response::error($message, []);
        }

        $message = ['success' =>  [__('Your account deleted successfully!')]];
        return ApiResponse::success($message, $user);
    }

}
