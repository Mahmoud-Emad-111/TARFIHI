<?php
namespace App\Http\Controllers\User;
use Exception;
use App\Models\Favourite;
use App\Models\Admin\Plan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Admin\Property;
use App\Http\Controllers\Controller;
use App\Models\Admin\PlanProperty;
use Illuminate\Support\Facades\Auth;
use App\Models\Frontend\PropertyReview;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index()
    {
        $page_title = __("Dashboard");
        $total_property = Property::where('user_id',auth()->user()->id)->get();
        $active_property = Property::where('user_id',auth()->user()->id)->where('status',1)->get();

        $property_review = PropertyReview::where('user_id',auth()->user()->id)->count();
        $favoraite = Favourite::where('user_id',auth()->user()->id)->where('status',1)->count();

        $properties = Property::where('user_id',auth()->user()->id)->latest()->paginate(3);

        // $start = strtotime(date('Y-m-01 00:00:00'));
        // $end = strtotime(date('Y-m-d 23:59:59'));

        $start = strtotime(date('Y-m-01'));
        $end = strtotime(date('Y-m-31'));

        $property_active_data = [];
        $property_pending_data = [];
        $property_cancel_data = [];
        $property_expire_data = [];

        $month_day = [];

        while ($start <= $end) {
            $start_date = date('Y-m-d', $start); // Convert the timestamp back to a date string for the query

            $active_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 1)->count();
            $pending_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 2)->count();
            $cancel_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 3)->count();
            $expire_property = Property::auth()->whereDate('created_at', $start_date)->where('status', 4)->count();


            $property_active_data[]    = $active_property;
            $property_pending_data[] = $pending_property;
            $property_cancel_data[]    = $cancel_property;
            $property_expire_data[]   = $expire_property;

            $month_day[] = $start_date;
            $start = strtotime('+1 day', $start); // Increment the timestamp by 1 day
        }


        // this chart for transaction
        $start = strtotime(date('Y-m-01')); // Start of the current month
        $end = strtotime(date('Y-m-t'));   // End of the current month

        // Initialize arrays to hold daily data
        $property_data = [
            'active' => [],
            'pending' => [],
            'cancel' => [],
            'expire' => [],
            'dates' => []
        ];

        while ($start <= $end) {
            $current_date = date('Y-m-d', $start); // Format the current date

            // Fetch property counts by status for the current date
            $property_data['active'][] = Transaction::auth()->whereDate('created_at', $current_date)->where('status', 1)->count();
            $property_data['pending'][] = Transaction::auth()->whereDate('created_at', $current_date)->where('status', 2)->count();
            $property_data['cancel'][] = Transaction::auth()->whereDate('created_at', $current_date)->where('status', 3)->count();
            $property_data['expire'][] = Transaction::auth()->whereDate('created_at', $current_date)->where('status', 4)->count();

            // Add the current date to the dates array
            $property_data['dates'][] = $current_date;

            // Increment to the next day
            $start = strtotime('+1 day', $start);
        }


        $chart_one_data = [
            'success_data'  => $property_active_data,
            'pending_data'  => $property_pending_data,
            'canceled_data' => $property_cancel_data,
            'expire_data'  => $property_expire_data,
        ];

        $chartData =[
            'chart_one_data'   => $chart_one_data,
            'month_day'        => $month_day,
        ];


        return view('user.dashboard',compact(
            "page_title",
            "total_property",
            "active_property",
            'property_review',
            'favoraite',
            'chartData',
            'property_data',
            'properties'
        ));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('frontend.index')->with(['success' => ['Logout Successfully!']]);
    }


    public function myPlan() {
        $page_title = __("My plan");
        $plan_id = auth()->user()->plan_id;
        $plan = Plan::where('id',$plan_id)->first();

        return view('user.sections.my-plan',compact('page_title','plan'));
    }


    public function deleteAccount(Request $request) {
        $validator = Validator::make($request->all(),[
            'target'        => 'required',
        ]);
        $validated = $validator->validate();
        $user = auth()->user();
        try{
            $user->status = 0;
            $user->save();
            Auth::logout();
            return redirect()->route('index')->with(['success' => ['Your account deleted successfully!']]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
    }

}
