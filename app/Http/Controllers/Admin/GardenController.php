<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\Garden;
use App\Models\Admin\Category;
use App\Models\Admin\PropertyImage;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use App\Http\Helpers\Response;

class GardenController extends Controller
{
    protected $languages;

    public function __construct()
    {
        $this->languages = \App\Models\Admin\Language::get();
    }

    public function index()
    {
        $page_title = __('Garden List');
        // include favourites count for admin listing
        $gardens = Garden::with('user')->withCount('favourites')->latest()->paginate(15);
        return view('admin.sections.garden.index', compact('gardens','page_title'));
    }

    /**
     * Display list of special gardens
     */
    public function specialIndex()
    {
        $page_title = __('Special Gardens');
        $gardens = Garden::with('user')->where('special', 1)->withCount('favourites')->latest()->paginate(15);
        return view('admin.sections.garden.special', compact('gardens','page_title'));
    }

    public function create()
    {
        $page_title = __('Garden Create');
        $categories = Category::where('status',1)->get();
        $languages = $this->languages;
        return view('admin.sections.garden.create', compact('page_title','categories','languages'));
    }

    public function store(Request $request)
    {
        $basic_field_name = [
            'title' => 'required|string|max:250',
            'address' => 'required|string',
            'description' => 'nullable|string'
        ];

        $data['language'] = $this->contentValidate($request, $basic_field_name);

        $insert = [];
        $insert['city_id'] = $request->input('city_id', 0);
        $insert['area_id'] = $request->input('area_id', 0);
        $insert['owner_id'] = $request->input('owner_id');
        $insert['title_ar'] = $data['language']['ar']['title'] ?? null;
        $insert['title_en'] = $data['language']['en']['title'] ?? null;
        $insert['address_ar'] = $data['language']['ar']['address'] ?? null;
        $insert['address_en'] = $data['language']['en']['address'] ?? null;
        $insert['description_ar'] = $data['language']['ar']['description'] ?? null;
        $insert['description_en'] = $data['language']['en']['description'] ?? null;
        $insert['country'] = $request->input('country');
        $insert['state'] = $request->input('state');
        $insert['latitude'] = $request->input('latitude');
        $insert['longitude'] = $request->input('longitude');
        $insert['ticket_price'] = $request->input('ticket_price') !== null ? floatval($request->input('ticket_price')) : null;
        $insert['special'] = $request->input('special') ? 1 : 0;
        $insert['created_by'] = auth()->user()->id ?? 0;

        $id = Garden::insertGetId($insert);

        // images (stored in garden_images)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '-' . Str::random(8) . '.' . $image->getClientOriginalExtension();
                $targetDir = get_files_path('garden-image');
                if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                $image->move($targetDir, $filename);
                \App\Models\Admin\GardenImage::insert(['garden_id' => $id, 'image' => $filename]);
            }
            // set main image from garden_images
            $first = \App\Models\Admin\GardenImage::where('garden_id', $id)->first();
            if ($first) Garden::where('id', $id)->update(['image' => $first->image]);
        }

        // sync activities
        if ($request->has('activities')) {
            $garden = Garden::find($id);
            if ($garden && method_exists($garden, 'categories')) {
                $garden->categories()->sync($request->input('activities'));
            }
        }

        return back()->with(['success' => [__('Garden created')]]);
    }

    public function edit($id)
    {
        $page_title = __('Garden Edit');
        $garden = Garden::with('gardenImages','categories')->findOrFail($id);
        $categories = Category::where('status',1)->get();
        $languages = $this->languages;
        return view('admin.sections.garden.edit', compact('page_title','garden','categories','languages'));
    }

    /**
     * Return languages array compatible with contentValidate (same as PropertyController)
     * @return array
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

    public function update(Request $request)
    {
        $garden = Garden::findOrFail($request->target);

        $basic_field_name = [
            'title_edit' => 'required|string|max:250',
            'address_edit' => 'required|string',
            'description_edit' => 'nullable|string'
        ];

        $language_wise_data = $this->contentValidate($request, $basic_field_name, 'garden-update');
        if ($language_wise_data instanceof \Illuminate\Http\RedirectResponse) return $language_wise_data;
        $language_wise_data = array_map(function($language) { return replace_array_key($language, '_edit'); }, $language_wise_data);

        $update = [];
        $update['title_ar'] = $language_wise_data['ar']['title'] ?? $garden->title_ar;
        $update['title_en'] = $language_wise_data['en']['title'] ?? $garden->title_en;
        $update['address_ar'] = $language_wise_data['ar']['address'] ?? $garden->address_ar;
        $update['address_en'] = $language_wise_data['en']['address'] ?? $garden->address_en;
        $update['description_ar'] = $language_wise_data['ar']['description'] ?? $garden->description_ar;
        $update['description_en'] = $language_wise_data['en']['description'] ?? $garden->description_en;
        $update['country'] = $request->input('country', $garden->country);
        $update['state'] = $request->input('state', $garden->state);
        // Ensure we store an explicit 0/1 for the special flag. Use the submitted value (checkbox)
        // The form now always submits a value for `special` (hidden 0 + checkbox 1),
        // so cast to integer to avoid keeping stale values.
        $update['special'] = $request->input('special') ? 1 : 0;
        $update['latitude'] = $request->input('latitude', $garden->latitude);
        $update['longitude'] = $request->input('longitude', $garden->longitude);
        $update['ticket_price'] = $request->input('ticket_price', $garden->ticket_price);
        $update['updated_by'] = auth()->user()->id ?? 0;

        $garden->update($update);

        // handle retained/deleted existing images
        $existingImageIds = $garden->gardenImages()->pluck('id')->toArray();
        $retainedImageIds = $request->input('retained_images', []);
        $imagesToDelete = array_diff($existingImageIds, $retainedImageIds);

        foreach ($imagesToDelete as $imageId) {
            $image = \App\Models\Admin\GardenImage::find($imageId);
            if ($image) {
                $oldFilePath = rtrim(get_files_path('garden-image') . DIRECTORY_SEPARATOR . $image->image, DIRECTORY_SEPARATOR);
                if (file_exists($oldFilePath)) unlink($oldFilePath);
                $image->delete();
            }
        }

        // handle replace for existing images (input name: replace_images{ID})
        $existingImages = $garden->gardenImages()->get();
        foreach ($existingImages as $existingImage) {
            $inputName = "replace_images" . $existingImage->id;
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $oldFilePath = rtrim(get_files_path('garden-image') . DIRECTORY_SEPARATOR . $existingImage->image, DIRECTORY_SEPARATOR);
                if (file_exists($oldFilePath)) unlink($oldFilePath);
                $filename = time() . '-' . $file->getClientOriginalName();
                $targetDir = get_files_path('garden-image');
                if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                $file->move($targetDir, $filename);
                $existingImage->image = $filename;
                $existingImage->save();
            }
        }

        // fresh new uploads (store in garden_images)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '-' . Str::random(8) . '.' . $image->getClientOriginalExtension();
                $targetDir = get_files_path('garden-image');
                if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
                $image->move($targetDir, $filename);
                \App\Models\Admin\GardenImage::insert(['garden_id' => $garden->id, 'image' => $filename]);
            }
        }

        // ensure main image is set if missing
        $first = \App\Models\Admin\GardenImage::where('garden_id', $garden->id)->first();
        if ($first && !$garden->image) {
            $garden->update(['image' => $first->image]);
        }

        // sync activities
        if ($request->has('activities')) {
            if (method_exists($garden, 'categories')) {
                $garden->categories()->sync($request->input('activities'));
            }
        }

        return back()->with(['success' => [__('Garden updated')]]);
    }

    public function delete(Request $request)
    {
        $garden = Garden::with('gardenImages')->where('id', $request->target)->firstOrFail();
        foreach ($garden->gardenImages as $img) {
            $path = rtrim(get_files_path('garden-image') . DIRECTORY_SEPARATOR . $img->image, DIRECTORY_SEPARATOR);
            if (file_exists($path)) unlink($path);
            $img->delete();
        }
        $garden->delete();
        return back()->with(['success' => [__('Garden deleted')]]);
    }

    public function statusUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'status' => 'required|boolean',
            'data_target' => 'required|string',
        ]);

        if ($validator->stopOnFirstFailure()->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }
        $validated = $validator->safe()->all();
        $id = $validated['data_target'];
        $garden = Garden::findOrFail($id);
        if(!$garden) {
            $error = ['error' => [__('Garden not found in our system')]];
            return Response::error($error,null,404);
        }
        try{
            $garden->update([
                'active' => ($validated['status'] == true) ? 0 : 1,
            ]);
        }catch(\Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }
        $success = ['success' => [__('Garden status updated successfully')]];
        return Response::success($success,null,200);
    }

    // reuse contentValidate from PropertyController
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
                        // Enforce Arabic fields to be required regardless of default language
                        if($langCode === 'ar') {
                            $validation_rules[$input_name] = $basic_field_name[$input_name_check];
                        } else {
                            if($current_local == $langCode) {
                                $validation_rules[$input_name] = $basic_field_name[$input_name_check];
                            } else {
                                $validation_rules[$input_name] = str_replace("required","nullable",$basic_field_name[$input_name_check]);
                            }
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
