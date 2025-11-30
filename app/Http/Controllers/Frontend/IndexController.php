<?php

namespace App\Http\Controllers\Frontend;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Favourite;
use App\Models\Admin\Plan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\Admin\Category;
use App\Models\Admin\Language;
use App\Models\Admin\Property;
use App\Jobs\PropertyExpireJob;
use App\Models\Admin\SetupPage;
use App\Models\Admin\UsefulLink;
use App\Models\Admin\PlanProperty;
use App\Models\Admin\SiteSections;
use App\Models\Frontend\Subscribe;
use App\Constants\SiteSectionConst;
use App\Http\Controllers\Controller;
use App\Models\Frontend\Announcement;
use App\Models\Frontend\ContactRequest;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Providers\Admin\BasicSettingsProvider;

class IndexController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(BasicSettingsProvider $basic_settings)
    {



        // $plan = Plan::where('status',1)->where('slug','free-pack')->first();
        // User::where('id', auth()->user()->id)->update(['plan_id' => $plan->id]);

        // if ($plan->expiration_date==0) {
        //     $date = 0;
        // }else {
        //     $currentDateTime = new \DateTime();
        //     $expirationDate = clone $currentDateTime;
        //     switch ($plan->expiration_day) {
        //         case 'd':
        //             $interval = 'day';
        //             break;
        //         case 'm':
        //             $interval = 'month';
        //             break;
        //         default:
        //             $interval = 'year';
        //             break;
        //     }
        //     $expirationDate->modify("+{$plan->expiration_date} {$interval}");

        //     $diff = $currentDateTime->diff($expirationDate);
        //     $daysRemaining = $diff->days;
        // }

        // if ($plan->expiration_date != 0) {
        //     $timeInSeconds = $daysRemaining * 86400;
        //     $user_id = auth()->user()->id;

        //     PropertyExpireJob::dispatch($user_id)->delay(now()->addSeconds($timeInSeconds));
        // }




        $page_title = $basic_settings->get()?->site_name . " | " . $basic_settings->get()?->site_title;

        $properties = Property::with('propertyImage')->limit(6)->where('status',1)->where('admin_permission',1)->where('user_permission',1)->get();
        $amenities = Amenity::where('status',1)->get();
        $categories = Category::where('status',1)->get();

        $featured_properties = Property::with('propertyImage')->where('featured',1)->where('status',1)->where('admin_permission',1)->where('user_permission',1)->get();
        // $favourite = Favourite::where('user_id',auth()->user()->id)->get();


        $section_slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $banner_section = SiteSections::getData($section_slug)->first();



        $recently_viewed = [];
        $value = Session::get('recently_viewed');
        if (!empty($value)) {
            $recently_viewed = Property::with('propertyImage')->whereIn('slug', $value)->get();
        }

        $page_section       = SetupPage::where('slug','home')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();


        return view('frontend.index',compact(
            'page_title',
            'properties',
            'amenities',
            'categories',
            'featured_properties',
            'recently_viewed',
            'page_section'

        ));
    }

    public function subscribe(Request $request) {

        $validator = Validator::make($request->all(),[
            'name'      => 'required|string',
            'email'     => "required|string|email|max:255|unique:subscribes",
        ]);

        if($validator->fails()) return redirect('/#subscribe-form')->withErrors($validator)->withInput();

        $validated = $validator->validate();
        try{
            Subscribe::create([
                'name'          => $validated['name'],
                'email'         => $validated['email'],
                'created_at'    => now(),
            ]);
        }catch(Exception $e) {
            return redirect('/#subscribe-form')->with(['error' => ['Failed to subscribe. Try again']]);
        }

        return redirect(url()->previous() .'/#subscribe-form')->with(['success' => ['Subscription successful!']]);
    }

    public function contactMessageSend(Request $request) {

        $validated = Validator::make($request->all(),[
            'name'      => "required|string|max:255",
            'email'     => "required|email|string|max:255",
            'phone'     => "required|string|max:255",
            'message'   => "required|string|max:5000",
        ])->validate();

        try{
            ContactRequest::create($validated);
        }catch(Exception $e) {
            return back()->with(['error' => ['Failed to send message. Please Try again']]);
        }

        return back()->with(['success' => ['Message send successfully!']]);
    }

    public function usefulLink($slug) {
        $useful_link = UsefulLink::where("slug",$slug)->first();
        if(!$useful_link) abort(404);

        $basic_settings = BasicSettingsProvider::get();

        $app_local = get_default_language_code();
        $page_title = $useful_link->title?->language?->$app_local?->title ?? $basic_settings->site_name;

        // return view('frontend.pages.useful-link',compact('page_title','useful_link'));
    }


    public function languageSwitch($lang) {

        $language = Language::where("code",$lang)->first();
        if(!$language) {
            return back()->with(['error' => ['Oops! Language Not Found!']]);
        }
        Session::put('local',$lang);
        Session::put('local_dir',$language->dir);

        return back()->with(['success' => ['Language Switch to ' . $language->name ]]);
    }




}
