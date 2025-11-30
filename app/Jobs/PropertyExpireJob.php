<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\Admin\Property;
use Illuminate\Support\Facades\Log;
use App\Constants\PaymentGatewayConst;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class PropertyExpireJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $user_id;

    public function __construct($user_id)
    {
        $this->user_id = $user_id;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Property::where('user_id',$this->user_id)->update(['status' => PaymentGatewayConst::EXPIRE]);
    }
}
