<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Frontend;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    //
     public function GetSlider(){
        $slider = Frontend::find(1);
        return view('admin.backend.slider.get_slider',compact('slider'));
    }
   public function UpdateSlider(Request $request)
{
    $slider_id = $request->id;
    $slider = Frontend::find($slider_id);
    if ($request->file('image')) {
    $image = $request->file('image');
    $manager = new ImageManager(new Driver());
    $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    $img = $manager->read($image);
    $img->resize(600,488)->save(public_path('upload/slider/'.$name_gen));
    $save_url = 'upload/slider/'.$name_gen;

    // Delete old image before overwriting the path
    if (file_exists(public_path($slider->image))) {
        @unlink(public_path($slider->image));
    }

    $slider->image = $save_url;
}
    // Update remaining fields
    $slider->title = $request->title;
    $slider->description = $request->description;
    $slider->link = $request->link;
    $slider->title1 = $request->title1;
    $slider->description1 = $request->description1;

    $slider->save();

    $notification = array(
        'message' => 'Slider Updated Successfully',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);
}

public function GetAbout(){
        $about = Frontend::find(1);
        return view('admin.backend.about.get_about',compact('about'));
    }

public function UpdateAbout(Request $request, $id)
{
    $about = Frontend::find($id);
    $about->title = $request->title;
    $about->description = $request->description;

    if ($request->file('image')) {
        $image = $request->file('image');
        $manager = new ImageManager(new Driver());
        $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        $img = $manager->read($image);
        $img->resize(600,488)->save(public_path('upload/about/'.$name_gen));
        $save_url = 'upload/about/'.$name_gen;

        // Delete old image before overwriting the path
        if (file_exists(public_path($about->image))) {
            @unlink(public_path($about->image));
        }

        $about->image = $save_url;
    }

    $about->save();

    $notification = array(
        'message' => 'About Updated Successfully',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);
}

}
