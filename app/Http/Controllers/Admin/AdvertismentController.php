<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdPopup;
use Illuminate\Http\Request;

class AdvertismentController extends Controller
{
    public function index(Request $request)
    {

        $data = AdPopup::latest()->get();


        return view('admin.settings.advertisment',compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'image' => 'required|max:7168'

            ]);

        $ad_popup = new AdPopup();
        if(!empty($request->image)){
            $ad_popup->image= $request->image;
        }
        $ad_popup->save();

        return response()->json(['status'=>200,'message' => ' تم حفظ البيانات  بنجاح .' , "data"=>null ]);

    }

    public function destroy($id)
    {
        $ad_popup = AdPopup::find($id);
        $ad_popup->delete();
    }
}
