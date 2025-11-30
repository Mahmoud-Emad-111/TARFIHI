<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Language;
use App\Models\Admin\Property;
use App\Models\Admin\FloorPlan;
use App\Constants\LanguageConst;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class FloorPlanCotroller extends Controller
{
    public function list(Request $request)
    {
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;

        // $sender_wallet = FloorPlan::where('user_id', auth()->user()->id)->whereHas("propertyData",function($q) {
        //     $q->where("status",1);
        // })->get();

        $floor_plan = FloorPlan::where('user_id', auth()->user()->id)->get();

        $floorPlans = $floor_plan->map(function ($item) use ($lang, $default) {
            $title = $item->data?->language?->$lang?->title ?? $item->data?->language?->$default?->title;

            return [
                'id'         => $item->id ?? '',
                'title'      => $title ?? '',
                'image'      => $item->image ?? '',
                'bedrooms'   => $item->bedrooms ?? '',
                'bathrooms'  => $item->bathrooms ?? '',
                'sqft'       => $item->sqft ?? '',
                'created_at' => $item->created_at ?? '',
                'updated_at' => $item->updated_at ?? '',
            ];
        });



            $data = [
                'default_image' => get_files_public_path('default'),
                'image_path'    => get_files_public_path('property-image'),
                'floor_plans'          => $floorPlans,

            ];

            $message = ['success' => [__('Floor Plan Data Fetch Successful')]];
            return ApiResponse::success($message, $data);

    }


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'property_id' => "required|integer",
            'bedrooms'    => 'required|integer',
            'bathrooms'   => 'required|integer',
            'sqft'        => 'required|string',
            'image'       => 'required|mimes:png,jpg,jpeg,svg,webp',
            ]
        );

        $validated = $validator->validate();

        if($validator->fails()){
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $basic_field_name = [
            'title'          => "required|string|max:500",
        ];
        $data['language']         = $this->contentValidate($request,$basic_field_name);
        $slugData                 = Str::slug($data['language']['en']['title']);
        $validated['title']       = $data['language']['en']['title'];
        $validated['slug']        = $slugData;
        $validated['data']        = $data;
        $validated['property_id'] = $request->property_id;
        $validated['user_id']     = auth()->user()->id;
        $validated['created_at']    = now();

        if ($request->hasFile('image')) {
            // Store the file and get the path
            $file = $request->file('image');
            $filename = time() . '-' . $file->getClientOriginalName(); // Generate a unique file name
            $targetDir = get_files_path('property-image');
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $file->move($targetDir, $filename); // Move the file to the desired location

            // Store only the file name in the database
            $validated['image'] = $filename;
        }

        try{
            FloorPlan::create($validated);
        }catch(Exception $e) {
            $message = ['error' => [__('Something went wrong! Please try again')]];
            return ApiResponse::onlyError($message);
        }

        $message = ['success' => [__('Floor Plan created successfully!')]];
        return ApiResponse::onlySuccess($message);

    }


    public function edit(Request $request) {
        $floor_plan = FloorPlan::find($request->id);
        $lang = $request->lang;
        $default = language_const()::NOT_REMOVABLE;
        // $title = $floor_plan->data?->language?->$lang->title ?? $floor_plan->data?->language?->$default->title;
        $language = $floor_plan->data?->language;

        // property
        $data = [
            'id'         => $floor_plan->id ?? '',
            'language'      => $language ?? '',
            'image'      => $floor_plan->image ?? '',
            'bedrooms'   => $floor_plan->bedrooms ?? '',
            'bathrooms'  => $floor_plan->bathrooms ?? '',
            'sqft'       => $floor_plan->sqft ?? '',
            'created_at' => $floor_plan->created_at ?? '',
            'updated_at' => $floor_plan->updated_at ?? '',
        ];

        $message = ['success' => [__('Floor Plan created successfully!')]];
        return ApiResponse::success($message, $data);
    }



    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'property_id' => "required|integer",
            'bedrooms'    => 'required|integer',
            'bathrooms'   => 'required|integer',
            'sqft'        => 'required|string',
        ]);

        $validated = $validator->validate();
        if($validator->fails()){
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $floor_plan = FloorPlan::find($request->target);
        if(!$floor_plan) {
            $message = ['error' => [__('Floor Plan not found!')]];
            return ApiResponse::onlyError($message);
        }

        $basic_field_name = [
            'title'          => "required|string|max:150",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name);
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        // $language_wise_data = array_map(function($language) {
        //     return replace_array_key($language,"_edit");
        // },$language_wise_data);

        $data['language']          = $language_wise_data;

        $validated['title']        = $data['language']['en']['title'];
        $validated['data']         = $data;
        $validated['property_id '] = $request->property_id;

        if($request->hasFile('image')) {
            $image = get_files_from_fileholder($request,'image');
            $upload = upload_files_from_path_dynamic($image,'property-image',$floor_plan->image);
            $validated['image'] = $upload;
        }

        try {
            $floor_plan->update($validated);
            $message = ['success' => [__('Floor plan Update Successfully!')]];
            return ApiResponse::onlySuccess($message);

        } catch (Exception $e) {
            $message = ['error' => [__('Something went wrong! Please try again')]];
            return ApiResponse::onlyError($message);


        }

    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'target'        => 'required|string',
        ]);
        $validated = $validator->validate();
        $floor_plan = FloorPlan::where("id",$validated['target'])->first();

        try{
            if ($floor_plan) {
                $image_link = get_files_path('property-image') . '/' . $floor_plan->image;
                delete_file($image_link);
                $floor_plan->delete();
            } else {
                $message = ['error' => [__('Floor plan not found!')]];
                return ApiResponse::onlyError($message);
            }
        }catch(Exception $e) {
            $message = ['error' => [__('Something went wrong! Please try again')]];
            return ApiResponse::onlyError($message);
        }

        $message = ['success' => [__('Floor plan deleted successfully!')]];
        return ApiResponse::onlySuccess($message);
    }




      //Language
      public function languages() {
        $languages = Language::whereNot('code',LanguageConst::NOT_REMOVABLE)->select("code","name")->get()->toArray();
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
