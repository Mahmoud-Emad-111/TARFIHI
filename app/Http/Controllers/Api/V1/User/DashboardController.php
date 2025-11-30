<?php

namespace App\Http\Controllers\Api\V1\User;

use Carbon\CarbonPeriod;
use App\Models\Favourite;
use App\Models\UserWallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Constants\GlobalConst;
use App\Http\Helpers\Response;
use App\Models\Admin\Property;
use Illuminate\Support\Carbon;
use App\Models\UserNotification;
use App\Models\UserHasInvestPlan;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Constants\PaymentGatewayConst;
use App\Models\Frontend\PropertyReview;
use App\Providers\Admin\CurrencyProvider;

class DashboardController extends Controller
{
    public function dashboard() {
        $default_currency = CurrencyProvider::default();

        // User Wallets
        $user_wallets = UserWallet::auth()->whereHas('currency',function($q) use ($default_currency) {
            $q->where('code',$default_currency->code);
        })->select('id','user_id','currency_id','balance','status','created_at')->with(['currency' => function($q) {
            $q->select('id','code');
        }])->get();

        // Top Chart

        $total_property = Property::where('user_id',auth()->user()->id)->count();
        $active_property = Property::where('user_id',auth()->user()->id)->where('status',1)->count();
        $property_review = PropertyReview::where('user_id',auth()->user()->id)->count();
        $favoraite = Favourite::where('user_id',auth()->user()->id)->where('status',1)->count();

        $properties_data = [
            'total_property' => $total_property ?? 0,
            'active_property' => $active_property ?? 0,
            'property_review' => $property_review ?? 0,
            'favoraite' => $favoraite ?? 0,
        ];

        // Chart Data
        $monthly_day_list = CarbonPeriod::between(now()->startOfDay()->subDays(30),today()->endOfDay())->toArray();
        $define_day_value = array_fill_keys(array_values($monthly_day_list),"0.00");

        // User Information
        $user_info = auth()->user()->only([
            'id',
            'firstname',
            'lastname',
            'fullname',
            'username',
            'email',
            'image',
            'mobile_code',
            'mobile',
            'full_mobile',
            'email_verified',
            'kyc_verified',
            'two_factor_verified',
            'two_factor_status',
            'two_factor_secret',
        ]);

        $profile_image_paths = [
            'base_url'          => url("/"),
            'path_location'     => files_asset_path_basename("user-profile"),
            'default_image'     => files_asset_path_basename("profile-default"),
        ];


        // for chart
        $start = strtotime(date('Y-m-01'));
        $end = strtotime(date('Y-m-t')); // Ensure it fetches until the last day of the month

        $property_chart = [];

        while ($start <= $end) {
            $start_date = date('Y-m-d', $start);

            $active_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 1)->count();
            $pending_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 2)->count();
            $cancel_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 3)->count();
            $expire_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 4)->count();

            $property_chart[] = [
                'date'     => $start_date,
                'pending'  => $pending_property,
                'active'   => $active_property,
                'canceled' => $cancel_property,
                'expired'  => $expire_property,
            ];

            $start = strtotime('+1 day', $start);
        }

        // return response()->json(['property-chart' => $property_chart]);



        return Response::success([__('User dashboard data fetch successfully!')],[
            'instructions'  => [
                'transaction_types' => [
                    PaymentGatewayConst::TYPEMEMBERSHIP,
                ],
                'recent_transactions'   => [
                    'status'        => '1: Success, 2: Pending, 3: Rejected, 4: EXPIRE, 5:WAITING',
                ],

            ],

            'user_info'     => $user_info,
            'wallets'       => $user_wallets,

            'chart_data'        => [
                'mini_chart'        => $properties_data,
                'property-chart'      => $property_chart,
            ],
            'profile_image_paths'   => $profile_image_paths,
        ]);
    }

    // public function notifications() {
    //     return Response::warning(['This section is under maintenance!'],[],503);
    // }

    public function notifications()
    {
        $notifications = UserNotification::auth()->latest()->get()->map(function($item){
            return[
                'id' => $item->id,
                'type' => $item->type??"",
                'title' => $item->message->title??"",
                'message' => $item->message->message??"",
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });
        return Response::success([__('User Notification data fetched successfully!')], ['notifications' => $notifications], 200);
    }
}
