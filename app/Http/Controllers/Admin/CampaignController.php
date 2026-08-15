<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CampaignReview;
use App\Models\Campaign;
use Image;
use Toastr;
use Str;
use File;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $show_data = Campaign::orderBy('id', 'DESC')->get();
        return view('backEnd.campaign.index', compact('show_data'));
    }
    public function create()
    {
        $products = Product::where(['status' => 1])->select('id', 'name', 'status')->get();
        return view('backEnd.campaign.create', compact('products'));
    }

   private function deleteImage($path)
{
    if (!empty($path) && file_exists(public_path(str_replace('public/', '', $path)))) {
        unlink(public_path(str_replace('public/', '', $path)));
    }
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'product_id' => 'required|array|min:1',
            'product_id.*' => 'exists:products,id',

            'short_description' => 'nullable',
            'description' => 'nullable',

            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_one' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_two' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_three' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'review' => 'required',

            'deadline' => 'nullable|date|after:now',

            'top_title_1' => 'nullable|string|max:255',
            'top_title_2' => 'nullable|string|max:255',
            'heading_1' => 'nullable|string|max:255',
            'feature_1' => 'nullable|string|max:255',
            'feature_2' => 'nullable|string|max:255',
            'heading_2' => 'nullable|string|max:255',
            'heading_3' => 'nullable|string|max:255',
            'heading_4' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'billing_details' => 'nullable|string',
        ]);

        $input = $request->except(['image', 'product_id']);

        $input['status'] = true;
        $input['slug'] = Str::slug($request->name);
        $input['video'] = $this->getYouTubeVideoId($request->video);

        // Banner
        if ($request->hasFile('banner')) {

    $this->deleteImage($update_data->banner);

    $banner = $request->file('banner');

    $bannerName = time() . '-' . strtolower(preg_replace('/\s+/', '-', $banner->getClientOriginalName()));

    $uploadPath = 'public/uploads/campaign/';

    $banner->move($uploadPath, $bannerName);

    $input['banner'] = $uploadPath . $bannerName;

} else {
    $input['banner'] = $update_data->banner;
}

        // Image One
        if ($request->hasFile('image_one')) {

    $this->deleteImage($update_data->image_one);

    $image = $request->file('image_one');

    $name = time() . '-image-one.webp';

    $path = 'public/uploads/campaign/';

    Image::make($image->getRealPath())
        ->encode('webp', 90)
        ->save($path.$name);

    $input['image_one'] = $path.$name;

} else {
    $input['image_one'] = $update_data->image_one;
}

        // Image Two
        if ($request->hasFile('image_two')) {

    $this->deleteImage($update_data->image_two);

    $image = $request->file('image_two');

    $name = time() . '-image-two.webp';

    $path = 'public/uploads/campaign/';

    Image::make($image->getRealPath())
        ->encode('webp',90)
        ->save($path.$name);

    $input['image_two'] = $path.$name;

} else {
    $input['image_two'] = $update_data->image_two;
}

        // Image Three
        if ($request->hasFile('image_three')) {

    $this->deleteImage($update_data->image_three);

    $image = $request->file('image_three');

    $name = time() . '-image-three.webp';

    $path = 'public/uploads/campaign/';

    Image::make($image->getRealPath())
        ->encode('webp',90)
        ->save($path.$name);

    $input['image_three'] = $path.$name;

} else {
    $input['image_three'] = $update_data->image_three;
}

        // Create Campaign
        $campaign = Campaign::create($input);

        // Save ALL selected products into pivot table
        $campaign->products()->sync($request->product_id);

        // Review Images
        if ($request->hasFile('image')) {

    // Delete all existing review images
    $reviews = CampaignReview::where('campaign_id', $update_data->id)->get();

    foreach ($reviews as $review) {

        $this->deleteImage($review->image);

        $review->delete();
    }

    // Upload new images
    foreach ($request->file('image') as $image) {

        $name = time() . '-' . uniqid() . '.'.$image->getClientOriginalExtension();

        $uploadPath = 'public/uploads/campaign/';

        $image->move($uploadPath, $name);

        CampaignReview::create([
            'campaign_id' => $update_data->id,
            'image' => $uploadPath.$name,
        ]);
    }
}

        Toastr::success('Success', 'Campaign created successfully');

        return redirect()->route('campaign.index');
    }




    public function edit($id)
{
    // Campaign with products and images
    $edit_data = Campaign::with(['images', 'products'])->findOrFail($id);

    // All active products
    $products = Product::where('status', 1)
        ->select('id', 'name', 'status')
        ->get();

    // Already selected product IDs
    $selectedProductIds = $edit_data->products->pluck('id')->toArray();

    return view(
        'backEnd.campaign.edit',
        compact(
            'edit_data',
            'products',
            'selectedProductIds'
        )
    );
}



    public function update(Request $request)
{
    $request->validate([
        'name' => 'nullable',
        'short_description' => 'nullable',
        'description' => 'nullable',

        'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'image_one' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'image_two' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'image_three' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

        'product_id' => 'required|array|min:1',
        'product_id.*' => 'exists:products,id',

        'image.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

        'review' => 'nullable',

        'deadline' => 'nullable|date',

        'top_title_1' => 'nullable|string|max:255',
        'top_title_2' => 'nullable|string|max:255',
        'heading_1' => 'nullable|string|max:255',
        'feature_1' => 'nullable|string|max:255',
        'feature_2' => 'nullable|string|max:255',
        'heading_2' => 'nullable|string|max:255',
        'heading_3' => 'nullable|string|max:255',
        'heading_4' => 'nullable|string|max:255',
        'note' => 'nullable|string',
        'billing_details' => 'nullable|string',
    ]);

    $update_data = Campaign::findOrFail($request->hidden_id);

    $input = $request->except([
        'hidden_id',
        'product_id',
        'files',
        'image'
    ]);

    $input['status'] = $request->has('status') ? 1 : 0;
    $input['slug'] = strtolower(Str::slug($request->name));
    $input['video'] = $this->getYouTubeVideoId($request->video);

    /*
    |--------------------------------------------------------------------------
    | Banner
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('banner')) {

        if ($update_data->banner && File::exists($update_data->banner)) {
            File::delete($update_data->banner);
        }

        $banner = $request->file('banner');

        $bannerName = time() . '-' . strtolower(
            preg_replace('/\s+/', '-', $banner->getClientOriginalName())
        );

        $uploadPath = 'public/uploads/campaign/';

        $banner->move($uploadPath, $bannerName);

        $input['banner'] = $uploadPath . $bannerName;

    } else {

        $input['banner'] = $update_data->banner;
    }

    /*
    |--------------------------------------------------------------------------
    | Image One
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('image_one')) {

        if ($update_data->image_one && File::exists($update_data->image_one)) {
            File::delete($update_data->image_one);
        }

        $image = $request->file('image_one');

        $name = time() . '-image-one.webp';

        $path = 'public/uploads/campaign/';

        Image::make($image->getRealPath())
            ->encode('webp', 90)
            ->save($path . $name);

        $input['image_one'] = $path . $name;

    } else {

        $input['image_one'] = $update_data->image_one;
    }

    /*
    |--------------------------------------------------------------------------
    | Image Two
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('image_two')) {

        if ($update_data->image_two && File::exists($update_data->image_two)) {
            File::delete($update_data->image_two);
        }

        $image = $request->file('image_two');

        $name = time() . '-image-two.webp';

        $path = 'public/uploads/campaign/';

        Image::make($image->getRealPath())
            ->encode('webp', 90)
            ->save($path . $name);

        $input['image_two'] = $path . $name;

    } else {

        $input['image_two'] = $update_data->image_two;
    }

    /*
    |--------------------------------------------------------------------------
    | Image Three
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('image_three')) {

        if ($update_data->image_three && File::exists($update_data->image_three)) {
            File::delete($update_data->image_three);
        }

        $image = $request->file('image_three');

        $name = time() . '-image-three.webp';

        $path = 'public/uploads/campaign/';

        Image::make($image->getRealPath())
            ->encode('webp', 90)
            ->save($path . $name);

        $input['image_three'] = $path . $name;

    } else {

        $input['image_three'] = $update_data->image_three;
    }

    /*
    |--------------------------------------------------------------------------
    | Update Campaign
    |--------------------------------------------------------------------------
    */

    $update_data->update($input);

    /*
    |--------------------------------------------------------------------------
    | Sync Products (Pivot Table)
    |--------------------------------------------------------------------------
    */

    $update_data->products()->sync($request->product_id);

    /*
    |--------------------------------------------------------------------------
    | Upload Review Images
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('image')) {

        foreach ($request->file('image') as $image) {

            $name = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            $uploadPath = 'public/uploads/campaign/';

            $image->move($uploadPath, $name);

            CampaignReview::create([
                'campaign_id' => $update_data->id,
                'image' => $uploadPath . $name,
            ]);
        }
    }

    Toastr::success('Success', 'Data updated successfully');

    return redirect()->route('campaign.index');
}
    public function inactive(Request $request)
    {
        $inactive = Campaign::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Campaign::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {

        $delete_data = Campaign::find($request->hidden_id);
        $delete_data->delete();

        $campaign = Product::whereNotNull('campaign_id')->get();
        foreach ($campaign as $key => $value) {
            $product = Product::find($value->id);
            $product->campaign_id = null;
            $product->save();
        }
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function imgdestroy(Request $request)
    {
        $delete_data = CampaignReview::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function getYouTubeVideoId($input)
    {
        // Check if the input is a valid YouTube video ID (11 characters long)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $input)) {
            return $input; // Return the ID directly if it's valid
        }

        // Regular expression to match YouTube video URLs
        $pattern = '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';

        // Execute the regex pattern
        preg_match($pattern, $input, $matches);

        // Check if a match was found and return the video ID or null
        return isset($matches[1]) ? $matches[1] : null;
    }

}
