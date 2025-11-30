<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\Property;
use App\Models\UserSupportTicket;
use App\Constants\NotificationConst;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Constants\PaymentGatewayConst;
use App\Models\Admin\AdminNotification;
use App\Providers\Admin\BasicSettingsProvider;
use Pusher\PushNotifications\PushNotifications;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Dashboard";

        $transactions = Transaction::get();


        $last_month_start =  date('Y-m-01', strtotime('-1 month', strtotime(date('Y-m-d'))));
        $last_month_end =  date('Y-m-31', strtotime('-1 month', strtotime(date('Y-m-d'))));
        $this_month_start = date('Y-m-01');
        $this_month_end = date('Y-m-d');
        $this_weak = date('Y-m-d', strtotime('-1 week', strtotime(date('Y-m-d'))));
        $this_month = date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d'))));
        $this_year = date('Y-m-d', strtotime('-1 year', strtotime(date('Y-m-d'))));

        //Support Tickets
        $total_tickets = UserSupportTicket::toBase()->count();

        $active_tickets =  UserSupportTicket::active()->count();
        $pending_tickets = UserSupportTicket::Pending()->count();

        if($pending_tickets == 0 && $active_tickets != 0){
            $ticket_percent = 100;
        }elseif($pending_tickets == 0 && $active_tickets == 0){
         $ticket_percent = 0;
        }else{
           $ticket_percent = ($active_tickets / ($active_tickets + $pending_tickets)) * 100;
        }


        // Users
        $total_users = User::toBase()->count();
        $active_users =  User::active()->count();
        $unverified_users = User::emailUnverified()->count();
        $banned_users = User::toBase()->where('status', 0)->count();

        if($unverified_users == 0 && $active_users != 0){
            $user_percent = 100;
        }elseif($unverified_users == 0 && $active_users == 0){
         $user_percent = 0;
        }else{
           $user_percent = ($active_users / ($active_users + $unverified_users)) * 100;
        }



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
            $property_data['active'][] = Transaction::whereDate('created_at', $current_date)->where('status', 1)->count();
            $property_data['pending'][] = Transaction::whereDate('created_at', $current_date)->where('status', 2)->count();
            $property_data['cancel'][] = Transaction::whereDate('created_at', $current_date)->where('status', 3)->count();
            $property_data['expire'][] = Transaction::whereDate('created_at', $current_date)->where('status', 4)->count();

            // Add the current date to the dates array
            $property_data['dates'][] = $current_date;

            // Increment to the next day
            $start = strtotime('+1 day', $start);
        }



        // Properties
        $total_property = Property::count();
        $active_property = Property::where('status',1)->count();
        $pending_property = Property::where('status',2)->count();

        $active_percent = ($total_property == 0) ? 0 : (@$active_property / $total_property) * 100;


        // plan Revenue
        $donation_balance = Transaction::toBase()->where('type', PaymentGatewayConst::TYPEMEMBERSHIP)->where('status', 1)->sum('request_amount');
        $today_renew_balance = Transaction::toBase()
                                    ->where('type', PaymentGatewayConst::TYPEMEMBERSHIP)
                                    ->whereDate('created_at', $this_month_end)
                                    ->where('status', 1)
                                    ->count();


        $this_week_renew_balance = Transaction::toBase()
                                    ->where('type', PaymentGatewayConst::TYPEMEMBERSHIP)
                                    ->whereDate('created_at', '>=', $this_weak)
                                    ->where('status', 1)
                                    ->sum('request_amount');
        $this_month_renew_balance = Transaction::toBase()
                                    ->where('type', PaymentGatewayConst::TYPEMEMBERSHIP)
                                    ->whereDate('created_at', '>=', $this_month)
                                    ->where('status', 1)
                                    ->sum('request_amount');
        $this_year_renew_balance = Transaction::toBase()
                                    ->where('type', PaymentGatewayConst::TYPEMEMBERSHIP)
                                    ->whereDate('created_at', '>=', $this_year)
                                    ->where('status', 1)
                                    ->sum('request_amount');



        // Chart four | User analysis
        $chart_four = [$active_users, $banned_users,$unverified_users,$total_users];

        $chart_five = [round($today_renew_balance), round($this_week_renew_balance),round($this_month_renew_balance),round($this_year_renew_balance)];


        $chartData = [
            'chart_four_data'  => $chart_four,
            'chart_five_data'  => $chart_five,
        ];


        return view('admin.sections.dashboard.index',compact(
            'page_title',
            'total_tickets',
            'active_tickets',
            'pending_tickets',
            'ticket_percent',
            'total_users',
            'active_users',
            'unverified_users',
            'user_percent',

            'total_property',
            'active_property',
            'pending_property',
            'active_percent',
            'property_data',

            'donation_balance',

            'chartData',
            'transactions'




        ));
    }

    /**
     * Logout Admin From Dashboard
     * @return view
     */
    public function logout(Request $request) {

        $admin = auth()->user();
        pusher_unsubscribe("admin", $admin->id);

        try{
            $admin->update([
                'last_logged_out'   => now(),
                'login_status'      => false,
            ]);
        }catch(Exception $e) {
            // Handle Error
        }

        Auth::guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Function for clear admin notification
     */
    public function notificationsClear() {
        $admin = auth()->user();

        if(!$admin) {
            return false;
        }

        try{
            $admin->update([
                'notification_clear_at'     => now(),
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,404);
        }

        $success = ['success' => [__('Notifications clear successfully!')]];
        return Response::success($success,null,200);
    }
}
