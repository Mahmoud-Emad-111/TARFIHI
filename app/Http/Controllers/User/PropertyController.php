<?php

namespace App\Http\Controllers\User;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\Admin\Category;
use App\Models\Admin\Property;
use Carbon\Carbon;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use Illuminate\Http\RedirectResponse;
use App\Http\Helpers\Response;
use App\Models\Admin\SubCategory;
use App\Models\Admin\PropertyImage;
use App\Http\Controllers\Controller;
use App\Models\Admin\Plan;
use App\Models\Admin\PlanProperty;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use App\Models\User\PropertyDraft;

class PropertyController extends Controller
{

    protected $languages;

    public function __construct()
    {
        $this->languages = Language::get();
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = __("Property List");
        $properties = Property::where('user_id',auth()->user()->id)->latest()->paginate(5);
        $Plan_property = PlanProperty::where('user_id',auth()->user()->id)->first();
        return view('user.sections.properties.index', compact('page_title','properties','Plan_property'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = __("Property Create");
        $categories = Category::where('status',1)->get();
        $amenities = Amenity::where('status',1)->get();
        $languages = $this->languages;
        return view('user.sections.properties.create',compact('page_title','categories','amenities','languages'));
    }

    public function subcategoryGet(Request $request) {
        if ($request->ajax()) {


            $subcategories = SubCategory::where('category_id',$request->id)->get();
            $options= '';
            foreach ($subcategories as $value) {
                $options .= '<option value="'.$value->id.'"> '.$value->name.' </option>';
            }

            return response($options, 200)->header('Content-Type', 'text/html');
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title'                  => 'nullable|string',
            'type'                   => 'required|string',
            'description'            => 'nullable|string',
            'category'               => 'required|integer',
            'subcategory'            => 'required|integer',
            'price'                  => 'required|string',
            'offer_price'            => 'nullable|string',
            'qty'                    => 'required|integer',
            'area'                   => 'required|string',
            'rooms'                  => 'required|string',
            'address'                => 'nullable|string',
            'country'                => 'nullable|string',
            'city'                   => 'nullable|string',
            'sqft'                   => 'required|string',
            'per_sqft_price'         => 'required|string',
            'year_build'             => 'required|string',
            'heating'                => 'required|string',
            'property_id'            => 'required|string',
            'area_size'              => 'required|string',
            'size_prefix'            => 'required|string',
            'land_area'              => 'required|string',
            'land_area_side_postfix' => 'required|string',
            'bedrooms'               => 'required|string',
            'bathrooms'              => 'required|string',
            'bathrooms_sqft'         => 'required|string',
            'garages'                => 'required|string',
            'garage_size'            => 'required|string',
            'map'                    => 'required|string',
            'details'                => 'nullable|string',
            'featured'               => 'required|string',
            'amenities'              =>'nullable|array',
            'book_appointment'       =>'required|string',
            'visual_tour'              =>'nullable|string',
            'property_attachment'    => 'nullable|file|mimes:pdf,docx|max:51200'
        ]);

        $images = (array) $request->file('images');

        if (count($images) < 5) {
            return back()->with(['error' => [__('5 pictures should be given')]]);
        }


        $data             = [];
        $basic_field_name = [
            'title'       => "required|string|max:250",
            'address'     => "required|string|max:250",
            'description' => "required|string",
            'country'     => "required|string|max:250",
            'city'        => "required|string|max:250",
        ];

        $data['language'] = $this->contentValidate($request,$basic_field_name);
        $slugData         = Str::slug($data['language']['en']['title']);


        $validated               = $validator->validate();
        $validated['status']     = 2;
        $validated['user_id']    = auth()->user()->id;
        $validated['data']       = json_encode($data);
        $validated['created_at'] = now();
        $validated['slug']       = $slugData;


        $plan_id = auth()->user()->plan_id;
        $plan = PlanProperty::with('plan')->where('user_id', auth()->user()->id)
            ->where('plan_id', $plan_id)
            ->first();

        if ($plan) {
            if ($plan->property_listing <= 0) {
                return back()->with(['error' => [__('Your property listing is limited! please renew your plan')]]);
            }

            if ($plan->listing < $validated['qty'] || $plan->listing <= 0) {
                return back()->with([
                    'error' => [__('Your property quantity is limited! Please renew your plan.')]
                ]);
            }

            if ($plan->expire_date == Carbon::now()->format('Y-m-d')) {
                return back()->with(['error' => [__('Expire your plan! please renew your plan')]]);
            }

            if ($validated['featured'] == 1) {
                if ($plan->featured_property <= 0) {
                    return back()->with(['error' => [__('Your featured property is limited! please renew your plan')]]);
                }else {
                    $plan->featured_property -= 1;
                }
            }


            $plan->property_listing -= 1;
            $plan->listing -= $validated['qty'];

            $plan->save();
        } else {
            return back()->with(['error' => [__('Record not found our system')]]);
        }

        $validated['details'] = json_encode([
            'quantity' => $validated['qty'],
            'featured' => $validated['featured'],
        ]);



         // Handle amenities
        if ($request->has('amenities')) {
            $validated['amenities'] = json_encode($request->amenities); // Convert array to JSON
        }

        // Delete the draft after successful property creation
        PropertyDraft::where('id', $request->draft_id)->delete();

        try {

            // Check if the request has a file for property_attachment
            if ($request->hasFile('property_attachment')) {
                // Store the file and get the path
                $file = $request->file('property_attachment');
                $filename = time() . '-' . $file->getClientOriginalName(); // Generate a unique file name
                $docDir = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . 'property-document', DIRECTORY_SEPARATOR);
                if (!file_exists($docDir)) mkdir($docDir, 0755, true);
                $file->move($docDir, $filename); // Move the file to the desired location

                // Store only the file name in the database
                $validated['property_attachment'] = $filename;
            }
            $id = Property::insertGetId($validated);

            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $randomString = Str::random(10); // Generate a random 10-character string
                    $extension = $image->getClientOriginalExtension(); // Get the file extension
                    $filename = time() . '-' . $randomString . '.' . $extension; // Create a unique filename
                    $targetDir = get_files_path('property-image');
                    if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                    $path = $image->move($targetDir, $filename);
                    $imagePaths[] = $path;

                    PropertyImage::insert([
                        'property_id' => $id,
                        'image' => $filename,
                    ]);
                }
            }

            // Expire Count



            return redirect()->route('user.property.index')->with(['success' => [__('Property Create Successfully!')]]);
        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $page_title = __("Property Edit");
        $categories = Category::where('status',1)->get();
        $subcategories = SubCategory::where('status',1)->get();
        $amenities = Amenity::where('status',1)->get();
        $properties = Property::with('propertyImage')->find($id);
        $languages = $this->languages;

        return view('user.sections.properties.edit',compact('page_title','properties','categories','subcategories','amenities','languages'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'                  => 'nullable|string',
            'type'                   => 'nullable|string',
            'description'            => 'nullable|string',
            'category'               => 'required|integer',
            'subcategory'            => 'required|integer',
            'price'                  => 'required|string',
            'offer_price'            => 'nullable|string',
            'qty'                    => 'required|integer',
            'area'                   => 'required|string',
            'rooms'                  => 'required|string',
            'address'                => 'nullable|string',
            'country'                => 'nullable|string',
            'city'                   => 'nullable|string',
            'sqft'                   => 'required|string',
            'per_sqft_price'         => 'required|string',
            'year_build'             => 'required|string',
            'heating'                => 'required|string',
            'property_id'            => 'required|string',
            'area_size'              => 'required|string',
            'size_prefix'            => 'required|string',
            'land_area'              => 'required|string',
            'land_area_side_postfix' => 'required|string',
            'bedrooms'               => 'required|string',
            'bathrooms'              => 'required|string',
            'bathrooms_sqft'         => 'required|string',
            'garages'                => 'required|string',
            'garage_size'            => 'required|string',
            'map'                    => 'required|string',
            'featured'               => 'required|string',
            'book_appointment'       => 'required|string|url',
            'visual_tour'            => 'nullable|string',
            // 'images'                 => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
            // 'amenities'              => 'required|string',
            'property_attachment'    => 'nullable|file|mimes:pdf,docx|max:51200',
        ]);

        $validated = $validator->validate();

        $property = Property::find($request->target);

        $basic_field_name = [
            'title_edit'       => "required|string|max:255",
            'address_edit'     => "required|string|max:150",
            'description_edit' => "required|string",
            'country_edit'     => "required|string|max:150",
            'city_edit'        => "required|string|max:150",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name,"category-update");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $data['language']  = $language_wise_data;
        $slugData = Str::slug($data['language']['en']['title']);
        // $validated['status'] = 1;
        $validated['slug'] = $slugData;
        $validated['data']       = $data;
        // $validated['updated_at'] = now();


        $plan_id = auth()->user()->plan_id;
        $plan = PlanProperty::with('plan')->where('user_id', auth()->user()->id)
            ->where('plan_id', $plan_id)
            ->first();

        if ($plan) {
            if ($plan->property_listing <= 0) {
                return back()->with(['error' => [__('Your property listing is limited! please renew your plan')]]);
            }

            if ($plan->listing == 0) {
                return back()->with(['error' => [__('Your property quantity is limited! please renew your plan')]]);
            }

            if ($plan->expire_date == Carbon::now()->format('Y-m-d')) {
                return back()->with(['error' => [__('Expire your plan! please renew your plan')]]);
            }

            if ($validated['featured'] == 1) {
                if ($plan->featured_property <= 0) {
                    return back()->with(['error' => [__('Your featured property is limited! please renew your plan')]]);
                }else {
                    $plan->featured_property -= 1;
                }
            }


            $plan->property_listing -= 1;
            // $plan->listing += $validated['qty'];
            $plan->listing -= 1;


            // $plan->save();
        } else {
            return back()->with(['error' => [__('Record not found our system')]]);
        }

        try {

             // remove image delete from database
             $removeExistingImages = $property->propertyImage()->pluck('id')->toArray();
             $images = [];
             $retainedImageIds = $request->input('retained_images', []);
             $imagesToDelete = array_diff($removeExistingImages, $retainedImageIds);

             foreach ($imagesToDelete as $imageId) {
                 $image = PropertyImage::find($imageId);
                 if ($image) {
                     $oldFilePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . $image->image, DIRECTORY_SEPARATOR);
                     if (file_exists($oldFilePath)) {
                         unlink($oldFilePath); // Delete the old file
                     }
                     $image->delete();
                 }
             }


             //  existing replace image remove and new existing new image save

             $existingImages = $property->propertyImage()->get();
             foreach ($existingImages as $existingImage) {
                 $inputName = "replace_images" . $existingImage->id;
                 if ($request->hasFile($inputName)) {
                     $file = $request->file($inputName);
                     $oldFilePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . $existingImage->image, DIRECTORY_SEPARATOR);
                     if (file_exists($oldFilePath)) {
                         unlink($oldFilePath);
                     }
                     // Upload the new image file
                     $filename = time() . '-' . $file->getClientOriginalName();
                     $targetDir = get_files_path('property-image');
                     if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                     $file->move($targetDir, $filename);
                     $existingImage->image = $filename;
                     $existingImage->save();
                 }
             }

            // Handle amenities
            if ($request->has('amenities')) {
                $validated['amenities'] = $request->amenities; // Convert array to JSON
            }

            // Handle property_attachment
            if ($request->hasFile('property_attachment')) {
                // Delete old property_attachment if it exists
                if ($property->property_attachment) {
                    $oldFilePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . 'property-document' . DIRECTORY_SEPARATOR . $property->property_attachment, DIRECTORY_SEPARATOR);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath); // Delete the old file
                    }
                }

                // Store the new property_attachment
                $file = $request->file('property_attachment');
                $filename = time() . '-' . $file->getClientOriginalName();
                $docDir = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . 'property-document', DIRECTORY_SEPARATOR);
                if (!file_exists($docDir)) mkdir($docDir, 0755, true);
                $file->move($docDir, $filename);
                $validated['property_attachment'] = $filename;
            }

            //  fresh new image upload

            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $randomString = Str::random(10); // Generate a random 10-character string
                    $extension = $image->getClientOriginalExtension(); // Get the file extension
                    $filename = time() . '-' . $randomString . '.' . $extension; // Create a unique filename
                    $targetDir = get_files_path('property-image');
                    if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                    $path = $image->move($targetDir, $filename);
                    $imagePaths[] = $path;

                    PropertyImage::insert([
                        'property_id' => $request->target,
                        'image' => $filename,
                    ]);
                }
            }


            $property->update($validated);

            return redirect()->route('user.property.index')->with(['success' => [__('Property Update Successfully!')]]);

        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request) {

        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $property = Property::with('propertyImage')->where("id",$validated['target'])->first();

        if ($property->property_attachment) {
            $oldFilePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . 'property-document' . DIRECTORY_SEPARATOR . $property->property_attachment, DIRECTORY_SEPARATOR);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath); // Delete the old file
            }
        }


        foreach ($property->propertyImage as $key => $value) {
            $oldImagePath = rtrim(get_files_path('property-image') . DIRECTORY_SEPARATOR . $value->image, DIRECTORY_SEPARATOR);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath); // Delete the old image file
            }
        }

        try{
            $property->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Property deleted successfully!')]]);
    }


    public function rejectionReason(Request $request) {
        $property = Property::findOrFail($request->target);
        if (!$property) {
            $message = ['success' =>  [__('Oops! Target not found!')]];
            return ApiResponse::onlySuccess($message);
        }
        $data = $property->reject_reason;

        $message = ['success' =>  [__('Reject Reason')]];
        return ApiResponse::success($message,$data);

    }


    public function permissionUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'status'                    => 'required|boolean',
            'data_target'               => 'required|string',
        ]);

        if ($validator->stopOnFirstFailure()->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }
        $validated = $validator->safe()->all();
        $id = $validated['data_target'];
        $plan = Property::findOrFail($id);
        if(!$plan) {
            $error = ['error' => [__('This Property not found in our system')]];
            return Response::error($error,null,404);
        }

        try{
            $plan->update([
                'user_permission' => ($plan->user_permission == true) ? false : true,
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }
        $success = ['success' => [__('Property status updated successfully')]];
        return Response::success($success,null,200);
    }


       /**
     * Method for get languages form record with little modification for using only this class
     * @return array $languages
     */
    public function languages()
    {
        $languages = Language::whereNot('code', LanguageConst::NOT_REMOVABLE)->select("code", "name")->get()->toArray();
        $languages[] = [
            'name'      => LanguageConst::NOT_REMOVABLE_CODE,
            'code'      => LanguageConst::NOT_REMOVABLE,
        ];
        return $languages;
    }




    public function contentValidate($request,$basic_field_name,$modal = null) {
        $languages = $this->languages();

        $current_local = get_default_language_code();
        $validation_rules = [];
        $language_wise_data = [];
        foreach($request->all() as $input_name => $input_value) {
            foreach($languages as $language) {
                $input_name_check = explode("_",$input_name);
                $input_lang_code = array_shift($input_name_check);
                $input_name_check = implode("_",$input_name_check);
                if($input_lang_code == $language['code']) {
                    if(array_key_exists($input_name_check,$basic_field_name)) {
                        $langCode = $language['code'];
                        if($current_local == $langCode) {
                            $validation_rules[$input_name] = $basic_field_name[$input_name_check];
                        }else {
                            $validation_rules[$input_name] = str_replace("required","nullable",$basic_field_name[$input_name_check]);
                        }
                        $language_wise_data[$langCode][$input_name_check] = $input_value;
                    }
                    break;
                }
            }
        }
        if($modal == null) {
            $validated = Validator::make($request->all(),$validation_rules)->validate();
        }else {
            $validator = Validator::make($request->all(),$validation_rules);
            if($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with("modal",$modal);
            }
            $validated = $validator->validate();
        }

        return $language_wise_data;
    }


}
