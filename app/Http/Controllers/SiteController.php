<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Favourite;
use App\Models\Admin\Plan;
use App\Models\UserWallet;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\TemporaryData;
use App\Models\Admin\Category;
use App\Models\Admin\Language;
use App\Models\Admin\Property;
use App\Models\Admin\FloorPlan;
use App\Models\Admin\SetupPage;
use App\Models\Admin\UsefulLink;
use App\Models\Frontend\Contact;
use App\Models\Admin\SocialShare;
use App\Models\Admin\SiteSections;
use Illuminate\Support\Facades\DB;
use App\Constants\SiteSectionConst;
use App\Models\Admin\PaymentGateway;
use App\Models\Admin\PropertyReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Frontend\Announcement;
use App\Constants\PaymentGatewayConst;
use App\Models\Frontend\ContactRequest;
use App\Models\Frontend\PropertyReview;
use Illuminate\Support\Facades\Session;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PaymentGatewayCurrency;
use App\Models\Frontend\AnnouncementCategory;
use App\Http\Helpers\Api\Helpers as apiResponse;
use App\Http\Helpers\PaymentGateway as PaymentGatewayHelper;
use Spatie\LaravelIgnition\Exceptions\ViewExceptionWithSolution;

class SiteController extends Controller
{

    public function BannerFilter(Request $request)
    {

        $section_slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $banner_section = SiteSections::getData($section_slug)->first();


        $query = Property::query()->with('categoryData')->where('admin_permission',1)->where('user_permission',1);

        if ($request->filled('search_type')) {
            $query->where('type', request()->search_type);
        }

        if ($request->filled('title')) {
            $query->whereRaw("
                JSON_SEARCH(
                    JSON_EXTRACT(data, '$.language'),
                    'one',
                    ?
                ) IS NOT NULL
            ", ['%' . $request->title . '%']);
        }


        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('category')) {
            $query->whereHas('categoryData', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', $request->bedrooms);
        }

        if ($request->filled('Bathrooms')) {
            $query->where('bathrooms', $request->Bathrooms);
        }

        if ($request->filled('year_build')) {
            $query->where('year_build', $request->year_build);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }


        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        if ($request->has('amenities') && is_array($request->amenities)) {
            $query->where(function ($query) use ($request) {
                foreach ($request->amenities as $amenity) {
                    $query->orWhereJsonContains('amenities', $amenity);
                }
            });
        }

        $properties = $query->get();

        $amenities = Amenity::where('status',1)->get();
        $categories = Category::where('status',1)->get();

        return view('frontend.page.filter-result',compact(
            'amenities',
            'categories',
            'properties',
            'banner_section'
        ));


    }

    public function compare()
    {
        $page_title = __('Compare');
        $session_data = session()->get('property_ids');
        $properties = [];
        if ($session_data) {
            $properties = Property::whereIn('id',$session_data)->limit(3)->latest()->where('admin_permission',1)->where('user_permission',1)->get();
        }
        return view('frontend.page.compare',compact('page_title','properties'));
    }


    public function compareAllProperty()
    {
        $page_title = __('Compare');
        $properties = Property::where('admin_permission',1)->where('user_permission',1)->where('status',1)->latest()->paginate(9);
        return view('frontend.page.all-compare-property',compact('page_title','properties'));
    }

    public function compareStore($id, Request $request)
    {
        $session_data = session()->get('property_ids', []);

        if ($session_data && in_array($id, $session_data)) {
            return back()->with(['error' => [__('You can\'t compare the same property')]]);
        }

        if (count($session_data) >= 3) {
            return back()->with(['error' => [__('You can not compare more than 3 properties')]]);
        }
        $session_data[] = $id;
        $request->session()->put('property_ids', $session_data);
        return redirect()->route('compare');
    }

    public function compareRemove()
    {
        session()->forget('property_ids');
        return back()->with(['success' => [__('All properties removed from compare list')]]);
    }


    public function compareSingleRemove($id)
    {
        $session_data = session()->get('property_ids');
        $key = array_search($id, $session_data);
        if($key !== false){
            unset($session_data[$key]);
        }
        session()->put('property_ids', $session_data);
        return back()->with(['success' => [__('Property removed from compare list')]]);
    }


    public function properties()
    {
        $page_title = __('Properties');

        $request = request();

        $query = Property::with('categoryData')->where('admin_permission',1)->where('user_permission',1)->where('status',1);

        if ($request->filled('title')) {
            $query->where('title', 'LIKE', '%' . $request->title . '%');
        }elseif ($request->filled('country')) {
            $query->where('country', $request->country);
        }elseif ($request->filled('bedrooms')) {
            # code...
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', $request->bedrooms);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', $request->bathrooms);
        }

        // // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        $properties = $query->paginate(4);
        $featured_properties = Property::with('propertyImage')->where('featured',1)->where('status',1)->where('admin_permission',1)->where('user_permission',1)->latest()->limit(5)->get();
        return view('frontend.page.properties',compact('page_title','properties','featured_properties'));
    }

    public function membership(){
        $page_title = __('Membership');
        $plans = Plan::where('status',1)->get();
        return view('frontend.page.membership',compact('page_title','plans'));
    }


    public function membershipPayment($plan_id){
        $page_title = __('Membership Payment');
        $plans = Plan::findOrFail($plan_id);
        $payment_gateways = PaymentGateway::active()->addMoney()->automatic()->get();
        $payment_gateways_currencies = PaymentGateway::addMoney()->automatic()->active()->with('currencies')->has("currencies")->get();

        return view('frontend.page.membership-payment',compact('page_title','plans','payment_gateways','payment_gateways_currencies'));
    }



    public function submit(Request $request){

        if (!Auth::check()) {
            return back()->with(['error' => [__('Please login first')]]);
        }

        $validated = Validator::make($request->all(),[
            'amount'          => 'required|numeric|gt:0',
            'payment_gateway' => 'required|string',
            'currency'        => 'required|string',
            'plan_id'         => 'required|integer',
        ])->validate();

        $request->merge(['payment_type' => PaymentGatewayConst::TYPEMEMBERSHIP]);
        try{
            $instance = PaymentGatewayHelper::init($request->all())->type(PaymentGatewayConst::TYPEMEMBERSHIP)->setProjectCurrency(PaymentGatewayConst::PROJECT_CURRENCY_SINGLE)->gateway()->render();
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return $instance;


    }


    public function success(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('frontend.index')->with(['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again').'.']]);
        $checkTempData = $checkTempData->toArray();
        try{
            PaymentGatewayHelper::init($checkTempData)->type(PaymentGatewayConst::TYPEMEMBERSHIP)->responseReceive();
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route("frontend.index")->with(['success' => [__('Payment Successfully')]]);
    }


    public function cancel(Request $request, $gateway) {
        $token = session()->get('identifier') ?? $request->token;
        if( $token){
            TemporaryData::where("identifier",$token)->delete();
        }
        return redirect()->route('membership')->with(['error' => [__('Payment Cancelled')]]);
    }

    public function propertyDetails($slug){
        // recently viewed properties
        $deviceIdentifier = hash('sha256', request()->ip() . request()->header('User-Agent'));
        $recentlyViewed = Session::get('recently_viewed', []);
        if (!in_array($slug, $recentlyViewed)) {
            $recentlyViewed[] = $slug;
            Session::put('recently_viewed', $recentlyViewed);
        }
        Session::put('device_identifier', $deviceIdentifier);

        // Increment the view count for the property
        $property = Property::where('slug', $slug)->first();
        if ($property) {
            $property->view = $property->view + 1;
            $property->save();
        }

        $properties = Property::with('propertyImage','categoryData','subcategoryData')->where('slug',$slug)->where('admin_permission',1)->where('user_permission',1)->first();
        $amenities_id = $properties->amenities ?? [];
        $amenities = Amenity::whereIn('id', $amenities_id)->get();
        $related_properties = Property::with('propertyImage')->where('category',$properties->category)->where('admin_permission',1)->where('user_permission',1)->limit(3)->get();
        $floor_plans = FloorPlan::where('property_id',$properties->id)->get();
        $review = PropertyReview::with('user')->where('property_id', $properties->id)->latest()->Limit(5)->get();

        // Calculate the average rating
        $average_rating = $review->avg('rating');
        $totalRatings = $review->count();

        // Calculate counts for each rating (1 to 5 stars)
        $ratingCounts = [
            5 => $review->where('rating', 5)->count(),
            4 => $review->where('rating', 4)->count(),
            3 => $review->where('rating', 3)->count(),
            2 => $review->where('rating', 2)->count(),
            1 => $review->where('rating', 1)->count(),
        ];

        // Check if all ratings are 4 or above
        $allAboveFour = $review->every(function ($item) {
            return $item->rating >= 4; // Access individual model's rating
        });

        // Round the average rating to 1 decimal place
        $averageRating = $totalRatings > 0 ? round($average_rating, 1) : 0;

        // for social share
        $socialShare = SocialShare::where('status',1)->get();

        $page_title = __('Property Details');

        return view('frontend.page.property-details',compact(
            'page_title',
            'properties',
            'amenities',
            'floor_plans',
            'related_properties',
            'review',
            'average_rating',
            'ratingCounts',
            'totalRatings',
            'averageRating',
            'allAboveFour',
            'socialShare'
        ));
    }


    public function propertyReport(Request $request)
    {
        $property = Property::findOrFail($request->id);
        if (!$property) {
            return back()->with(['error' => [__('Property not found')]]);
        }

        if (!auth::check()) {
            return back()->with(['error' => [__('You are not authorized, Please login')]]);
        }

        if ($property->user_id == auth()->user()->id) {
            return back()->with(['error' => [__('You can not report your own property')]]);
        }
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
            'report_message' => 'required|max:500',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator);
        }
        $validated                   = $validator->validate();
        $validated['user_id']        = auth()->user()->id;
        $validated['property_id']    = $request->id;
        $validated['report_message'] = $request->report_message;
        $validated['date']           = now();

        try {
            PropertyReport::create($validated);
            return back()->with(['success' => [__('Report Send Successfully!')]]);
        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
    }


    public function attachmentDownload($id)
    {
        $property = Property::findOrFail($id);
        $filePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . 'property-document' . DIRECTORY_SEPARATOR . $property->property_attachment, DIRECTORY_SEPARATOR);

        if (!File::exists($filePath)) {
            return abort(404, 'File not found.');
        }
        return Response::download($filePath);
    }


    public function review(Request $request)
    {
        if (!auth::check()) {
            return back()->with(['error' => [__('You are not authorized')]]);
        }
        $validator = Validator::make($request->all(),[
            'rating' => 'integer',
            'review' => 'required|max:200',
            'property_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal', 'add-category');
        }
        $validated = $validator->validate();
        $validated['service_id'] = $request->service_id;
        $validated['user_id'] = auth()->user()->id;
        $validated['date'] = now();

        try {
            PropertyReview::create($validated);
            return back()->with(['success' => [__('Review Send Successfully!')]]);
        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
    }


    public function favorite($property_id, Request $request)
    {
        $property = Property::where('id', $property_id)->first();
        if (Auth::user()) {
            if ($property->user_id == auth()->user()->id) {
                return back()->with(['error' => [__('You can not add your own property')]]);
            }else {
                $favorite = Favourite::where('user_id', auth()->user()->id)->where('property_id', $property_id)->first();
                if ($favorite) {
                    $favorite->delete();
                    return back()->with(['success' => [__('Remove this property favorite list')]]);
                }else {
                    Favourite::create([
                        'user_id'=> auth()->user()->id,
                        'property_id'=> $property_id,
                        'status'=> 1,
                    ]);
                }
            }
            return back()->with(['success' => [__('Property add to favorite list')]]);
        }else {
            return back()->with(['error' => [__('First you need to login')]]);
        }

    }

    public function contact() {
        $page_title = __('Contact');
        $section_slug = Str::slug(SiteSectionConst::CONTACT_US_SECTION);
        $contact_section = SiteSections::getData($section_slug)->first();
        $page_section       = SetupPage::where('slug','contact')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();
        return view('frontend.page.contact',compact('page_title','contact_section','page_section'));
    }


    public function contactStore(Request $request) {
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email'      => 'required',
                'message'    => 'required',
            ]);
            if($validator->stopOnFirstFailure()->fails()){
                $error = ['errors' => $validator->errors()];
                return Response::error($error, null, 500);
            }
            $validated = $validator->safe()->all();

            try {
                ContactRequest::create($validated);
            } catch (Exception $e) {
                $error = ['error' => __('Something went wrong! Please try again')];
                return Response::error($error, null, 500);
            }

            $message =  ['success'=>[__('Your message submitted')]];
            return apiResponse::success($message,null,200);


        }
    }





      /**
     * This method for store subscriber
     * @method POST
     * @return Illuminate\Http\Request Response
     * @param Illuminate\Http\Request $request
     */

     public function subscriber(Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:subscribers,email'
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $validated = $validator->safe()->all();

        try{
            Subs::create($validated);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Your email added to our newsletter')]]);

    }


    public function usefulLink($slug){
        $page_title = __("Useful Links");
        $page = UsefulLink::where('slug', $slug)->where('status', 1)->first();
        if(empty($page)){
            abort(404);
        }
        return view('frontend.page.useful-links',compact('page_title','page'));
    }



    public function fooerCategory($category_id){
        $page_title = __("Property");
        $featured_properties = Property::with('propertyImage')->where('featured',1)->where('status',1)->where('admin_permission',1)->where('user_permission',1)->latest()->limit(5)->get();
        $properties = Property::where('category',$category_id)->where('admin_permission',1)->where('user_permission',1)->paginate(9);

        return view('frontend.page.properties',compact('page_title','properties','featured_properties'));
    }


    public function blogs(){
        $page_title = __("Blogs");
        $recent_announcements = Announcement::with('category')->where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
        $categories = AnnouncementCategory::orderByDesc("id")->get();
        $announcements = Announcement::orderByDesc("id")->get();

        $page_section       = SetupPage::where('slug','blogs')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();


        return view('frontend.page.blogs',compact(
            'page_title',
            'categories',
            'announcements',
            'recent_announcements',
            'page_section'
        ));

    }


    public function blogDertails($id){
        $categories = AnnouncementCategory::orderByDesc("id")->get();
        $recent_announcements = Announcement::with('category')->where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
        $id = decrypt($id);
        $page_title = __("Blog Details");
        $blogTag = Announcement::with('category')->where('status', 1)->paginate(6);

        $blog = Announcement::where("id", $id)->where('status', 1)->first();
        if(empty($blog)){
            abort(404);
        }


        return view('frontend.page.blogDetails',compact(
            'page_title',
            'blog',
            'categories',
            'recent_announcements',
            'blogTag'
        ));

    }


    public function gallery(){
        $page_title = __("Gallery");
        $section_slug = Str::slug(SiteSectionConst::GALLERY_SECTION);
        $gallery_section = SiteSections::getData($section_slug)->first();

        $page_section       = SetupPage::where('slug','gallery')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();

        return view('frontend.page.gallery',compact('page_title','gallery_section','page_section'));
    }





}
