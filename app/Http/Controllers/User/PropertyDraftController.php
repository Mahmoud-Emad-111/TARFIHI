<?php

namespace App\Http\Controllers\User;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Amenity;
use App\Models\Admin\Category;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use App\Models\Admin\PlanProperty;
use App\Models\User\PropertyDraft;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PropertyDraftController extends Controller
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
        $page_title = __('Property Drafts');
        $properties = PropertyDraft::where('user_id', auth()->user()->id)->orderBy('created_at', 'desc')->paginate(10);
        $Plan_property = PlanProperty::where('user_id',auth()->user()->id)->first();
        return view('user.sections.properties.property_draft', compact('page_title','properties','Plan_property'));
    }

    public function create($id)
    {
        $draft_data = PropertyDraft::where('id', $id)->first();
        if (!$draft_data) {
            return redirect()->route('user.property.index')->with(['error' => [__('Property draft not found!')]]);
        }
        $page_title = __("Property Create");
        $categories = Category::where('status',1)->get();
        $amenities = Amenity::where('status',1)->get();
        $languages = $this->languages;
        return view('user.sections.properties.create',compact('page_title','draft_data','categories','amenities','languages'));
    }


    public function draftSave(Request $request) {

         $validator = Validator::make($request->all(),[
            'title'                  => 'nullable|string',
            'type'                   => 'nullable|string',
            'description'            => 'nullable|string',
            'category'               => 'nullable|integer',
            'subcategory'            => 'nullable|integer',
            'price'                  => 'nullable|string',
            'offer_price'            => 'nullable|string',
            'qty'                    => 'nullable|integer',
            'area'                   => 'nullable|string',
            'rooms'                  => 'nullable|string',
            'address'                => 'nullable|string',
            'country'                => 'nullable|string',
            'city'                   => 'nullable|string',
            'sqft'                   => 'nullable|string',
            'per_sqft_price'         => 'nullable|string',
            'year_build'             => 'nullable|string',
            'heating'                => 'nullable|string',
            'property_id'            => 'nullable|string',
            'area_size'              => 'nullable|string',
            'size_prefix'            => 'nullable|string',
            'land_area'              => 'nullable|string',
            'land_area_side_postfix' => 'nullable|string',
            'bedrooms'               => 'nullable|string',
            'bathrooms'              => 'nullable|string',
            'bathrooms_sqft'         => 'nullable|string',
            'garages'                => 'nullable|string',
            'garage_size'            => 'nullable|string',
            'map'                    => 'nullable|string',
            'details'                => 'nullable|string',
            'featured'               => 'nullable|string',
            'amenities'              => 'nullable|array',
            'book_appointment'       => 'nullable|string',
            'visual_tour'            => 'nullable|string',
            'property_attachment'    => 'nullable|file|mimes:pdf,docx|max:51200'
        ]);


        $data             = [];
        $basic_field_name = [
            'title'       => "nullable|string|max:250",
            'address'     => "nullable|string|max:250",
            'description' => "nullable|string",
            'country'     => "nullable|string|max:250",
            'city'        => "nullable|string|max:250",
        ];

        $data['language'] = $this->contentValidate($request,$basic_field_name);
        $slugData         = Str::slug($data['language']['en']['title']);


        $validated               = $validator->validate();
        $validated['status']     = 2;
        $validated['user_id']    = auth()->user()->id;
        $validated['data']       = $data;
        $validated['created_at'] = now();
        $validated['slug']       = $slugData;


        $validated['details'] = [
            'quantity' => $validated['qty'],
            'featured' => $validated['featured'],
        ];



         // Handle amenities
        if ($request->has('amenities')) {
            $validated['amenities'] = $request->amenities; // Convert array to JSON
        }



        try {
            $propertyDraft = PropertyDraft::find($request->draft_id);
            if ($propertyDraft) {
                $propertyDraft->update($validated);
            } else {
                $propertyDraft = PropertyDraft::create($validated);
            }
        } catch (Exception $e) {
            return back()->withErrors($validator)->withInput()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return redirect()->route('user.property.draft.index')->with(['success' => [__('Property saved as draft successfully!')]]);
    }




     public function delete(Request $request) {

        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $property = PropertyDraft::where("id",$validated['target'])->first();

        try{
            $property->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Property Draft deleted successfully!')]]);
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
