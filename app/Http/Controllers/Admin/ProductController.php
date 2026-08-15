<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productimage;
use App\Models\Productprice;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use Toastr;
use File;
use Str;
use Image;
use Illuminate\Support\Facades\Storage;

use DB;

class ProductController extends Controller
{
    public function getSubcategory(Request $request)
    {
        $subcategory = DB::table("subcategories")
        ->where("category_id", $request->category_id)
        ->pluck('subcategoryName', 'id');
        return response()->json($subcategory);
    }
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
        ->where("subcategory_id", $request->subcategory_id)
        ->pluck('childcategoryName', 'id');
        return response()->json($childcategory);
    }


    function __construct()
    {
         $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index','show']]);
         $this->middleware('permission:product-create', ['only' => ['create','store']]);
         $this->middleware('permission:product-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }


    public function index(Request $request)
    {
        if($request->keyword){
            $data = Product::orderBy('id','DESC')->where('name', 'LIKE', '%' . $request->keyword . "%")->with('image','category')->paginate(50);
        }else{
            $data = Product::orderBy('id','DESC')->with('image','category')->paginate(50);
        }
        return view('backEnd.product.index',compact('data'));
    }
    public function create()
    {
        $categories = Category::where('parent_id','=','0')->where('status',1)->select('id','name','status')->with('childrenCategories')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $colors = Color::where('status','1')->get();
        $sizes = Size::where('status','1')->get();
        return view('backEnd.product.create',compact('categories','brands','colors','sizes'));
    }


public function store(Request $request)
{
    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required',
        'new_price' => 'required|numeric',
        'purchase_price' => 'required|numeric',
        'stock' => 'required|integer',
        'description' => 'required|string',
        'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // Get last ID for slug and product code
    $last_id = Product::orderBy('id', 'desc')->first();
    $last_id = $last_id ? $last_id->id + 1 : 1;

    // Prepare input except files/relations
    $input = $request->except(['image', 'proSize', 'proColor']);
    $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$last_id));
    $input['status'] = $request->has('status') ? 1 : 0;
    $input['topsale'] = $request->has('topsale') ? 1 : 0;
    $input['campaign_id'] = $request->has('topsale') ? 1 : 0;
    $input['feature_product'] = $request->has('feature_product') ? 1 : 0;
    $input['product_code'] = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);

    // Create product
    $product = Product::create($input);

    // Attach sizes and colors
    if ($request->has('proSize')) {
        $product->sizes()->attach($request->proSize);
    }
    if ($request->has('proColor')) {
        $product->colors()->attach($request->proColor);
    }

    // Upload images
    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            $name = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $path = $image->storeAs('product', $name, 'public');

            Productimage::create([
                'product_id' => $product->id,
                'image' => 'storage/'.$path,
            ]);
        }
    }

    Toastr::success('Success', 'Product created successfully');
    return redirect()->route('products.index');
}

public function update(Request $request)
{
    // Validation
    $request->validate([
        'id' => 'required|exists:products,id',
        'name' => 'required|string|max:255',
        'category_id' => 'required',
        'new_price' => 'required|numeric',
        'purchase_price' => 'required|numeric',
        'stock' => 'required|integer',
        'description' => 'required|string',
        'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    $product = Product::findOrFail($request->id);

    // Prepare input
    $input = $request->except(['image', 'proSize', 'proColor']);
    $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$product->id));
    $input['status'] = $request->has('status') ? 1 : 0;
    $input['topsale'] = $request->has('topsale') ? 1 : 0;
    $input['feature_product'] = $request->has('feature_product') ? 1 : 0;

    // Update product
    $product->update($input);

    // Sync sizes and colors
    $product->sizes()->sync($request->proSize ?? []);
    $product->colors()->sync($request->proColor ?? []);

    // Upload new images
    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            $name = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $path = $image->storeAs('product', $name, 'public');

            Productimage::create([
                'product_id' => $product->id,
                'image' => 'storage/'.$path,
            ]);
        }
    }

    Toastr::success('Success', 'Product updated successfully');
    return redirect()->route('products.index');
}




    public function edit($id)
    {
        $edit_data = Product::with('images')->find($id);
        $categories = Category::where('parent_id','=','0')->where('status',1)->select('id','name','status')->get();
        $categoryId = Product::find($id)->category_id;
        $subcategoryId = Product::find($id)->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->select('id','subcategoryName','status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $totalsizes = Size::where('status',1)->get();
        $totalcolors = Color::where('status',1)->get();
        $selectcolors = Productcolor::where('product_id',$id)->get();
        $selectsizes = Productsize::where('product_id',$id)->get();
        return view('backEnd.product.edit',compact('edit_data','categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes','totalsizes', 'totalcolors'));
    }
    public function price_edit()
    {
        $products = DB::table('products')->select('id','name','status','old_price','new_price','stock')->where('status',1)->get();;
        return view('backEnd.product.price_edit',compact('products'));
    }
    public function price_update(Request $request)
{
    $ids = $request->ids;
    $oldPrices = $request->old_price;
    $newPrices = $request->new_price;
    $stocks = $request->stock;
    foreach ($ids as $key => $id) {
        $product = Product::select('id','name','status','old_price','new_price','stock')->find($id);

        if ($product) {
            $product->update([
                'old_price' => $oldPrices[$key],
                'new_price' => $newPrices[$key],
                'stock' => $stocks[$key],
            ]);
        }
    }
    Toastr::success('Success','Price update successfully');
    return redirect()->back();
}



    public function inactive(Request $request)
    {
        $inactive = Product::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Product::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    // public function destroy(Request $request)
    // {
    //     $delete_data = Product::find($request->hidden_id);
    //     $delete_data->delete();
    //     Toastr::success('Success','Data delete successfully');
    //     return redirect()->back();
    // }

   public function destroy(Request $request)
{
    $product = Product::findOrFail($request->hidden_id);

    $product->delete();

    Toastr::success('Success', 'Product deleted successfully');

    return redirect()->back();
}

    public function imgdestroy(Request $request)
    {
        $delete_data = Productimage::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
    public function pricedestroy(Request $request)
    {
        $delete_data = Productprice::find($request->id);
        $delete_data->delete();
        Toastr::success('Success','Product price delete successfully');
        return redirect()->back();
    }
    public function update_deals(Request $request){
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Hot deals product status change']);
    }
    public function update_feature(Request $request){
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Feature product status change']);
    }
    public function update_status(Request $request){
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Product status change successfully']);
    }
}
