<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Image;
use File;
use Toastr;

class BrandController extends Controller
{

    public function index(Request $request)
    {
        $data = Brand::orderBy('id', 'DESC')->get();
        return view('backEnd.brand.index', compact('data'));
    }
    public function create()
    {
        return view('backEnd.brand.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'status' => 'required',
        ]);
        // image with intervention
        $image = $request->file('image');
        if ($image) {
            $name =  time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadpath = 'uploads/brand/';
            $imageUrl = $uploadpath . $name;
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width = 210;
            $height = 210;
            $img->height() > $img->width() ? $width = null : $height = null;
            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($imageUrl);
        } else {
            $imageUrl = NULL;
        }


        $input = $request->all();
        $input['slug'] = strtolower(preg_replace('/\s+/u', '-', trim($request->name)));
        $input['image'] = $imageUrl;
        Brand::create($input);
        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('brands.index');
    }

    public function edit($id)
    {
        $edit_data = Brand::find($id);
        return view('backEnd.brand.edit', compact('edit_data'));
    }


    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $update_data = Brand::findOrFail($request->id);

        $input = $request->all();

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            // Generate image name
            $name = time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));

            $uploadpath = 'uploads/brand/';
            $imageUrl = $uploadpath . $name;

            // Process image
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);

            $width = 210;
            $height = 210;

            $img->height() > $img->width() ? $width = null : $height = null;

            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->save(public_path($imageUrl));

            // Delete old image
            if ($update_data->image && File::exists(public_path($update_data->image))) {
                File::delete(public_path($update_data->image));
            }

            $input['image'] = $imageUrl;
        } else {
            $input['image'] = $update_data->image;
        }

        $input['status'] = $request->status ? 1 : 0;

        $update_data->update($input);

        Toastr::success('Success', 'Data updated successfully');

        return redirect()->route('brands.index');
    }

    public function inactive(Request $request)
    {
        $inactive = Brand::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Brand::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }


    public function destroy(Request $request)
    {
        $brand = Brand::findOrFail($request->hidden_id);

        // Delete image from disk if it exists
        if ($brand->image && File::exists(public_path($brand->image))) {
            File::delete(public_path($brand->image));
        }

        // Delete brand
        $brand->delete();

        Toastr::success('Success', 'Data deleted successfully');

        return redirect()->back();
    }
}
