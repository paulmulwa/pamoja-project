<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ChoseUs;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ChoseUsController extends Controller
{
    // Show all 'Chose Us' entries
    public function AllChoseUs()
    {
        $chose = ChoseUs::latest()->get();
        return view('admin.backend.choseus.all_chose', compact('chose'));
    }
    public function AddChoseUs()
    {
        return view('admin.backend.choseus.add_chose');
    }


    public function StoreChoseUs(Request $request)
    {
        if ($request->file('icon')) {
            $icon = $request->file('icon');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$icon->getClientOriginalExtension();
            $img = $manager->read($icon);
            $img->resize(60,60)->save(public_path('upload/chose/'.$name_gen));
            $save_url = 'upload/chose/'.$name_gen;

            ChoseUs::create([
                'title' => $request->title,
                'description' => $request->description,
                'icon' => $save_url,
            ]);
        }

        $notification = array(
            'message' => 'Chose Us Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.chose')->with($notification);
    }

 public function EditChoseUs()
    {
        return view('admin.backend.choseus.edit_chose');
}
    public function UpdateChoseUs(Request $request, $id)
    {
        // Validate and update the data
        // Logic to update the 'Chose Us' information by ID
    }

    public function DeleteChoseUs($id)
    {
        // Logic to delete the 'Chose Us' information by ID
    }
}

