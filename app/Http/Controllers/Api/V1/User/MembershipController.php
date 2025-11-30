<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use App\Models\Admin\Plan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TemporaryData;
use App\Http\Helpers\Response;
use App\Http\Controllers\Controller;
use App\Models\Admin\PaymentGateway;
use Illuminate\Http\RedirectResponse;
use App\Constants\PaymentGatewayConst;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PaymentGatewayCurrency;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use App\Http\Helpers\PaymentGateway as PaymentGatewayHelper;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;

        $plants = Plan::where('status',1)->get()->map(function ($item) use($lang, $default) {
            $type = $item->type?->language?->$lang?->type ?? $item->type?->language?->$default?->type;

            if (isset($item->tag)&& $item->tag == 1) {
                 $tag = __("Popular");
            } else {
                $tag = '';
            }

            switch ($item->expiration_day) {
                case 'd':
                    $time = __('Days');
                    break;
                case 'm':
                    $time = __('Month');
                    break;
                case 'y':
                    $time = __('Year');
                    break;
                default:
                    $time = '';
            }

            if (@$item->expiration_date == 0) {
                $expiration_date = __('Lifetime');
            } else {
                $expiration_date = $item->expiration_date . ' ' . $time;
            }

            
            if (auth()->guard(get_auth_guard())->check()) {
                $user = auth()->guard(get_auth_guard())->user();
                $plan_id = $user->plan_id ?? null;
            
                if ($item->id == $plan_id) {
                    $activeStatus = true;
                }
            }
            

            return [
                'id'                => $item->id ?? '',
                'type'              => $type ?? '',
                'tag'               => $tag ?? '',
                'price'             => get_amount($item->price),
                'expiration_date'   => $expiration_date ?? '',
                'expiration_day'    => $item->expiration_day ?? '',
                'property_listing'  => $item->property_listing ?? '',
                'listings'          => $item->listings ?? '',
                'featured_property' => $item->featured_property ?? '',
                'active'            => $activeStatus ?? false,
            ];
        });

        $data = [
            'default_currency' => get_default_currency_symbol(),
            'data' => $plants
        ];

        $message = ['success' => [__('Plan Data Fetch Successful')]];
        return ApiResponse::success($message, $data);


    }


    public function info() {

        try{
            $payment_gateways = PaymentGateway::addMoney()->active()->get();
            $payment_gateways->makeHidden(['credentials','created_at','input_fields','last_edit_by','updated_at','supported_currencies','env','slug','title','alias','code']);
        }catch(Exception $e) {
            return ApiResponse::error([__('Failed to fetch data. Please try again')],[],500);
        }

        $data = [
            'payment_gateways' => $payment_gateways,
            'base_url'          => url("/"),
            'image_path' => files_asset_path_basename('payment-gateways'),
        ];

        return ApiResponse::success([__('Payment gateway fetch successfully!')],$data,200);


    }



    public function paymentSubmit(Request $request){

        try{
            $instance = PaymentGatewayHelper::init($request->all())->type(PaymentGatewayConst::TYPEMEMBERSHIP)->setProjectCurrency(PaymentGatewayConst::PROJECT_CURRENCY_SINGLE)->gateway()->api()->render();
        }catch(Exception $e) {
            return ApiResponse::error([$e->getMessage()],[],500);
        }

        if($instance instanceof RedirectResponse === false && isset($instance['gateway_type']) && $instance['gateway_type'] == PaymentGatewayConst::MANUAL) {
            return ApiResponse::error([__('Can\'t submit manual gateway in automatic link')],[],400);
        }

        return ApiResponse::success([__('Payment gateway response successful')],[
            'redirect_url'          => $instance['redirect_url'],
            'redirect_links'        => $instance['redirect_links'],
            'action_type'           => $instance['type']  ?? false,
            'address_info'          => $instance['address_info'] ?? [],
        ],200);


    }



    public function success(Request $request, $gateway){
        try{
            $token = PaymentGatewayHelper::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();

            if(!$temp_data) {
                if(Transaction::where('callback_ref',$token)->exists()) {
                    return Response::success([__('Transaction request sended successfully!')],[],400);
                }else {
                    return Response::error([__('Transaction failed. Record didn\'t saved properly. Please try again')],[],400);
                }
            }

            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $request->all();
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = PaymentGatewayHelper::init($temp_data)->type(PaymentGatewayConst::TYPEADDMONEY)->setProjectCurrency(PaymentGatewayConst::PROJECT_CURRENCY_MULTIPLE)->responseReceive();

            // return $instance;
        }catch(Exception $e) {
            return Response::error([$e->getMessage()],[],500);
        }
        return Response::success([__('Payment Successfully')]);
    }


    public function cancel(Request $request,$gateway) {
        $token = PaymentGatewayHelper::getToken($request->all(),$gateway);
        $temp_data = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        try{
            if($temp_data != null) {
                $temp_data->delete();
            }
        }catch(Exception $e) {
            // Handel error
        }
        return Response::success([__('Payment process cancel successfully!')],[],200);
    }




}
