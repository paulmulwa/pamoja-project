<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class AboutController extends Controller
{
    //
    public function GetAbout(){
        $about = AboutUs::find(1);
        return view('admin.backend.about.get_about',compact('about'));
    }

public function UpdateAbout(Request $request, $id)
{
    $about = AboutUs::find($id);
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
