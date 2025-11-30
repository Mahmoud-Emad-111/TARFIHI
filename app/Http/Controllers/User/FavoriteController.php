<?php

namespace App\Http\Controllers\User;

use App\Models\Favourite;
use Illuminate\Http\Request;
use App\Models\Admin\Property;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class FavoriteController extends Controller
{
    public function index()
    {
        $page_title = __('My Favorites');
        $favorites = Favourite::where('status',1)->get();
        $propertyIds = $favorites->pluck('property_id'); // Extract property_id from each Favourite model
        $properties = Property::whereIn('id', $propertyIds)->paginate(5);

        return view('user.sections.favourite',compact('page_title','properties'));
    }


    public function remove(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        try{
            $property = Favourite::where("property_id",$validated['target'])->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Property deleted successfully!')]]);

    }
}
