<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Toastr;
use Image;
use File;
use Str;
class CategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:category-list|category-create|category-edit|category-delete', ['only' => ['index','store']]);
         $this->middleware('permission:category-create', ['only' => ['create','store']]);
         $this->middleware('permission:category-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = Category::orderBy('id','DESC')->with('category')->get();
        // return $data;
        return view('backEnd.category.index',compact('data'));
    }
    public function create()
    {
        $categories = Category::orderBy('id','DESC')->select('id','name')->get();
        return view('backEnd.category.create',compact('categories'));
    }



public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'status' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $input = $request->all();

    // slug create
    $input['slug'] = Str::slug($request->name);

    $input['parent_id'] = $request->parent_id ? $request->parent_id : 0;
    $input['front_view'] = $request->front_view ? 1 : 0;

    $image = $request->file('image');

    if($image){

        $name = time().'-'.$image->getClientOriginalName();
        $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp',$name);
        $name = strtolower(preg_replace('/\s+/', '-', $name));

        $uploadpath = public_path('uploads/category/');

        // create folder if not exists
        if(!File::exists($uploadpath)){
            File::makeDirectory($uploadpath,0755,true);
        }

        $imageUrl = 'uploads/category/'.$name;

        $img = Image::make($image->getRealPath());
        $img->encode('webp',90);

        $width = "";
        $height = "";

        $img->height() > $img->width() ? $width=null : $height=null;

        $img->resize($width,$height,function ($constraint){
            $constraint->aspectRatio();
        });

        $img->save($uploadpath.$name);

        $input['image'] = $imageUrl;

    }else{
        $input['image'] = null;
    }

    Category::create($input);

    Toastr::success('Success','Category Created Successfully');

    return redirect()->route('categories.index');
}

    public function edit($id)
    {
        $edit_data = Category::find($id);
        $categories = Category::select('id','name')->get();
        return view('backEnd.category.edit',compact('edit_data','categories'));
    }






public function update(Request $request)
{
    $request->validate([
        'name' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $update_data = Category::findOrFail($request->id);

    $input = $request->all();

    // slug create
    $input['slug'] = Str::slug($request->name);

    $input['parent_id'] = $request->parent_id ? $request->parent_id : 0;
    $input['front_view'] = $request->front_view ? 1 : 0;
    $input['status'] = $request->status ? 1 : 0;

    $image = $request->file('image');

    if($image){

        $name = time().'-'.$image->getClientOriginalName();
        $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp',$name);
        $name = strtolower(preg_replace('/\s+/', '-', $name));

        $uploadpath = public_path('uploads/category/');

        // create folder if not exists
        if(!File::exists($uploadpath)){
            File::makeDirectory($uploadpath,0755,true);
        }

        $imageUrl = 'uploads/category/'.$name;

        $img = Image::make($image->getRealPath());
        $img->encode('webp',90);

        $width = "";
        $height = "";

        $img->height() > $img->width() ? $width=null : $height=null;

        $img->resize($width,$height,function ($constraint){
            $constraint->aspectRatio();
        });

        $img->save($uploadpath.$name);

        $input['image'] = $imageUrl;

        // delete old image
        if($update_data->image && File::exists(public_path($update_data->image))){
            File::delete(public_path($update_data->image));
        }

    }else{
        $input['image'] = $update_data->image;
    }

    $update_data->update($input);

    Toastr::success('Success','Category Updated Successfully');

    return redirect()->route('categories.index');
}

    public function inactive(Request $request)
    {
        $inactive = Category::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Category::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }

public function destroy(Request $request)
{
    $category = Category::findOrFail($request->hidden_id);

    // Delete image from disk
    if ($category->image && File::exists(public_path($category->image))) {
        File::delete(public_path($category->image));
    }

    // Delete category
    $category->delete();

    Toastr::success('Success', 'Category deleted successfully');

    return redirect()->back();
}
}
