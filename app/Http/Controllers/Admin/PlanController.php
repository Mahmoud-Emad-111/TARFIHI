<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Admin\Plan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;

class PlanController extends Controller
{
    protected $languages;

    public function __construct()
    {
        $this->languages = Language::get();
    }

    public function index()
    {
        $page_title = __('Plan List');
        $plans = Plan::get();
        $languages = $this->languages;
        return view('admin.sections.plan.index',compact('page_title','plans','languages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            'price'                => 'nullable',
            'expiration_date'      => 'required',
            'expiration_day'       => 'required',
            'property_listing'     => 'required',
            'listings'             => 'required',
            'featured_property'    => 'required',
            'tag'                  => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal', 'add-plan');
        }
        $validated = $validator->validate();

        if ($validated['property_listing'] > $validated['listings']) {
            return back()->with(['error' => [__('Property listing should not be more than listings')]]);

        }
        if ($validated['property_listing'] < $validated['featured_property'] ) {
            return back()->with(['error' => [__('Featured property should not be more than property listing')]]);
        }

        $basic_field_name = [
            'type'       => "required|string|max:255",
        ];
        $data['language'] = $this->contentValidate($request,$basic_field_name);

        $validated['type']       = $data;
        $validated['slug'] = Str::slug($data['language']['en']['type']);

        $validated['status'] = 1;

        if ($validated['tag'] == 1) {
            Plan::where('tag', 1)->update(['tag' => 0]);
        }

        try {
            Plan::create($validated);
            return back()->with(['success' => [__('Plan Create Successfully!')]]);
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



    public function statusUpdate(Request $request) {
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
        $plan = Plan::findOrFail($id);
        if(!$plan) {
            $error = ['error' => [__('Page plan not found in our system')]];
            return Response::error($error,null,404);
        }
        try{
            $plan->update([
                'status' => ($validated['status'] == true) ? false : true,
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }
        $success = ['success' => [__('Plan status updated successfully')]];
        return Response::success($success,null,200);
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

        $plans = Plan::find($request->target);
        if (!$plans) {
            return back()->with(['error' => __("Opps! Target Plan not found!")]);
        }
        $validator = Validator::make($request->all(), [
            'target'               => "required|integer",
            'price'                => "nullable",
            'expiration_date'      => "required",
            'property_listing'     => "required",
            'expiration_day'       => 'required',
            'listings'             => "required",
            'featured_property'    => "required",
            // 'support_availability' => "required",
            'tag'                  => "required",
        ]);
        $validated = $validator->validate();

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "#edit-plan");
        }

        if ($validated['property_listing'] > $validated['listings']) {
            return back()->with(['error' => [__('Property listing should not be more than listings')]]);

        }
        if ($validated['property_listing'] < $validated['featured_property'] ) {
            return back()->with(['error' => [__('Featured property should not be more than property listing')]]);
        }



        $basic_field_name = [
            'type_edit'          => "required|string|max:150",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name,"category-update");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $data['language']  = $language_wise_data;
        $validated['type']       = $data;
        $validated['slug'] = Str::slug($data['language']['en']['type']);

        // Check if any plan has a tag of 1 and update it to 0
        Plan::where('tag', 1)->update(['tag' => 0]);
        $validated['tag'] = 1; $validated['tag'] = 1;

        try {
            $plans->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__("Plan updated successfully!")]]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $category = Plan::where("id",$validated['target'])->first();
        try{
            $category->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Plan deleted successfully!')]]);
    }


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
