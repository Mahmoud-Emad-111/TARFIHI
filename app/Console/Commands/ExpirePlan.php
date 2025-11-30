<?php

namespace App\Console\Commands;

use App\Models\Admin\Property;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use App\Models\Admin\PlanProperty;

class ExpirePlan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $plan_id = auth()->user()->plan_id;
        $plan = PlanProperty::where('user_id',$user_id)->first();

        $expireDate = Carbon::parse($plan->expire_date);
        $today = Carbon::now();

        // Calculate the difference in days
        $daysUntilExpiration = $today->diffInDays($expireDate);
        // Convert days to seconds (1 day = 86400 seconds)
        $secondsUntilExpiration = $daysUntilExpiration * 86400;

        $properties = Property::where('user_id',$this->user_id)->update(['status' => 0]);
    }
}
