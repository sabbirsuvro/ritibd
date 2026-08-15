<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebSectionPublish;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class WebSectionPublishController extends Controller
{
    public function index()
    {
        $setting = WebSectionPublish::first();

        if (!$setting) {
            $setting = WebSectionPublish::create([
                'hero_section' => 'only_banner',
                'category_show_home' => 0,
                'hotdeal_show_home' => 0,
                'review_show_home' => 0,
                'mobilenav_show_home' => 0,
            ]);
        }

        return view('backEnd.websection_publish.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'hero_section' => 'required',
            'category_show_home' => 'required|boolean',
            'hotdeal_show_home' => 'required|boolean',
            'review_show_home' => 'required|boolean',
            'mobilenav_show_home' => 'required|boolean',
        ]);

        $setting = WebSectionPublish::first();

        $setting->update([
            'hero_section' => $request->hero_section,
            'category_show_home' => $request->category_show_home,
            'hotdeal_show_home' => $request->hotdeal_show_home,
            'review_show_home' => $request->review_show_home,
            'mobilenav_show_home' => $request->mobilenav_show_home,
        ]);
        Toastr::success('Success', 'Website section updated successfully');
        return redirect()->back();
    }
}
