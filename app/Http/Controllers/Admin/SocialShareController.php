<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\SocialShare;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SocialShareController extends Controller
{
    public function index()
    {
        $page_title = "Social Share Settings";
        $social_share = SocialShare::get();
        return view('admin.sections.social-share.index',compact('page_title','social_share'));
    }



    public function socialPermission(Request $request) {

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
        $social_share = SocialShare::findOrFail($id);
        if(!$social_share) {
            $error = ['error' => [__('This Property not found in our system')]];
            return Response::error($error,null,404);
        }
        try{
            $social_share->update([
                'status' => ($validated['status'] == true) ? false : true,
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }
        $success = ['success' => [__('Social Share status updated successfully')]];
        return Response::success($success,null,200);
    }



}
