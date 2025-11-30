<?php

namespace App\Traits\User;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Admin\Plan;
use App\Models\UserWallet;
use App\Models\Admin\Currency;
use App\Jobs\PropertyExpireJob;
use App\Models\Admin\PlanProperty;
use App\Models\Admin\Plan_property;

trait RegisteredUsers {
    protected function createUserWallets($user) {
        $currencies = Currency::active()->roleHasOne()->pluck("id")->toArray();
        $wallets = [];
        foreach($currencies as $currency_id) {
            $wallets[] = [
                'user_id'       => $user->id,
                'currency_id'   => $currency_id,
                'balance'       => 0,
                'status'        => true,
                'created_at'    => now(),
            ];
        }

        try{
            UserWallet::insert($wallets);
        }catch(Exception $e) {
            // handle error
            throw new Exception(__("Failed to create wallet! Please try again"));
        }
    }



    protected function planProperty(){

        // $plan = Plan::where('status',1)->where('slug','standard-pack')->first();
        $plan = Plan::where('status',1)->where('slug','free-pack')->first();
        User::where('id', auth()->user()->id)->update(['plan_id' => $plan->id]);

        if ($plan->expiration_date==0) {
            $date = 0;
        }else {
            $currentDateTime = new \DateTime();
            $expirationDate = clone $currentDateTime;
            switch ($plan->expiration_day) {
                case 'd':
                    $interval = 'day';
                    break;
                case 'm':
                    $interval = 'month';
                    break;
                default:
                    $interval = 'year';
                    break;
            }
            $expirationDate->modify("+{$plan->expiration_date} {$interval}");

            $diff = $currentDateTime->diff($expirationDate);
            $daysRemaining = $diff->days;
        }

        PlanProperty::create([
            'user_id'           => auth()->user()->id,
            'plan_id'           => @$plan->id,
            'property_listing'  => @$plan->property_listing,
            'listing'           => @$plan->listings,
            'featured_property' => @$plan->featured_property,
            'expire_date'       => $date ?? $daysRemaining,

        ]);


        if ($plan->expiration_date != 0) {
            $timeInSeconds = $daysRemaining * 86400;
            $user_id = auth()->user()->id;

            PropertyExpireJob::dispatch($user_id)->delay(now()->addSeconds($timeInSeconds));
        }

    }

    protected function planPropertyApi($user){

        // $plan = Plan::where('status',1)->where('slug','standard-pack')->first();
        $plan = Plan::where('status',1)->where('slug','free-pack')->first();
        User::where('id', $user->id)->update(['plan_id' => $plan->id]);

        if ($plan->expiration_date==0) {
            $date = 0;
        }else {
            $currentDateTime = new \DateTime();
            $expirationDate = clone $currentDateTime;
            switch ($plan->expiration_day) {
                case 'd':
                    $interval = 'day';
                    break;
                case 'm':
                    $interval = 'month';
                    break;
                default:
                    $interval = 'year';
                    break;
            }
            $expirationDate->modify("+{$plan->expiration_date} {$interval}");

            $diff = $currentDateTime->diff($expirationDate);
            $daysRemaining = $diff->days;
        }

        PlanProperty::create([
            'user_id'           => $user->id,
            'plan_id'           => @$plan->id,
            'property_listing'  => @$plan->property_listing,
            'listing'           => @$plan->listings,
            'featured_property' => @$plan->featured_property,
            'expire_date'       => $date ?? $daysRemaining,

        ]);


        if ($plan->expiration_date != 0) {
            $timeInSeconds = $daysRemaining * 86400;
            $user_id = $user->id;

            PropertyExpireJob::dispatch($user_id)->delay(now()->addSeconds($timeInSeconds));
        }

    }


}
