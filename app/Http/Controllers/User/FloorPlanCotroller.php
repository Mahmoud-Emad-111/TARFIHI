<?php

namespace App\Http\Controllers\User;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Language;
use App\Models\Admin\Property;
use App\Models\Admin\FloorPlan;
use App\Constants\LanguageConst;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;


class FloorPlanCotroller extends Controller
{

    protected $languages;

    public function __construct()
    {
        $this->languages = Language::get();
    }


    public function index()
    {
        $page_title = __('Floor Plan');
        $properties = Property::where('status',1)->latest()->get();
        $floor_plans = FloorPlan::where('user_id',auth()->user()->id)->latest()->paginate(10);
        return view('user.sections.floor-plan.index',compact('page_title','floor_plans','properties'));
    }


    public function storePage(Request $request)
    {
        $page_title = __('Add Floor Plan');
        $properties = Property::where('user_id',auth()->user()->id)->where('status', 1)->whereNotNull('user_id')->latest()->get();
        $languages = $this->languages;
        return view('user.sections.floor-plan.store',compact('page_title','properties','languages'));
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'property_id' => "required|integer",
            'bedrooms'    => 'required|integer',
            'bathrooms'   => 'required|integer',
            'sqft'        => 'required|string',
            'image'       => 'required|image|mimes:png,jpg,jpeg,svg,webp',
            ]
        );


        $validated = $validator->validate();

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','floor-plan-add');
        }

        $basic_field_name = [
            'title' => "required|string|max:255",
        ];
        $data['language']         = $this->contentValidate($request,$basic_field_name);
        $slugData                 = Str::slug($data['language']['en']['title']);
        $validated['title']       = $data['language']['en']['title'];
        $validated['slug']        = $slugData;
        $validated['data']        = $data;
        $validated['property_id'] = $request->property_id;
        $validated['user_id']     = auth()->user()->id;
        $validated['created_at']  = now();

        if($request->hasFile('image')) {
            $image = get_files_from_fileholder($request,'image');
            $upload = upload_files_from_path_dynamic($image,'property-image');
            $validated['image'] = $upload;
        }

        try{

            FloorPlan::create($validated);

        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return redirect()->route('user.floor-plan.index')->with(['success' => [__('Floor Plan created successfully!')]]);
    }


    public function edit($id)
    {
        $page_title = __('Edit Floor Plan');
        $properties = Property::where('status', 1)->whereNotNull('user_id')->latest()->get();
        $floor_plan = FloorPlan::find($id);
        $languages = $this->languages;
        return view('user.sections.floor-plan.edit',compact('page_title','floor_plan','properties','languages'));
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
        $floor_plan = FloorPlan::find($request->target);

        $basic_field_name = [
            'title_edit'          => "required|string|max:150",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name);
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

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
            return redirect()->route('user.floor-plan.index')->with(['success' => [__('Floor plan Update Successfully!')]]);

        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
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
            $image_link = get_files_path('property-image') . '/' . $floor_plan->image;
            delete_file($image_link);
            $floor_plan->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Floor plan deleted successfully!')]]);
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
