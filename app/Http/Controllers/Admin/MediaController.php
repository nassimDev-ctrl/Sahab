<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function storeMedia(Request $request, $table)
    {

        $file = $request->file('file');
        $ext = $file->getClientOriginalExtension();

        $name =  "";
        $path = "";
        switch ($table) {

            case "advertisment":
                $name = "image" . uniqid() . '_' . rand(1, 1000000) . "." . strtolower($ext);
                //$path = storage_path('app/public/uploads/advertisment');
                $path = 'photos/advertisment';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $name = "photos/advertisment/" . $name;
                break;

            case "notification":
                $name = "image" . uniqid() . '_' . rand(1, 1000000) . "." . strtolower($ext);
                //$path = storage_path('photos/notification/');
                $path = 'photos/notification/';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $name = "photos/notification/" . $name;
                break;
        }

        $file->move($path, $name);

        return response()->json([
            'name'          => $name,
            'original_name' => $file->getClientOriginalName(),
            "img2" => str_replace("/", "_", $name)
        ]);
    }

    public function destroyMedia($table, Request $request)
    {
        switch ($table) {
            // case "users":
            //     $item = User::find($request->user_id);
            //     $images = explode(",",$item->images);
            //     $key = array_search($request->image, $images);
            //     if($key !== false){

            //         unset($images[$key]);
            //     }
            //     $images =implode(",",$images);

            //     User::where('id','=',$request->user_id)->update(['images'=>$images]);
            //     return response()->json(["status"=>200,"images" =>$images, "img"=>$request->image , "img2"=>str_replace("/","_",$images)]);
            //     break;


            // case "offer_products":
            //     $item = Product::find($request->product_id);
            //     $offer_images = explode(",",$item->offer_image);
            //     $key = array_search($request->image, $offer_images);
            //     if($key !== false){

            //         unset($offer_images[$key]);
            //     }
            //     $offer_images =implode(",",$offer_images);

            //     Product::where('id','=',$request->product_id)->update(['offer_image'=>$offer_images]);
            //     return response()->json(["status"=>200,"offer_image" =>$offer_images, "img"=>$request->image , "img2"=>str_replace("/","_",$offer_images)]);
            //     break;
        }
    }
}
