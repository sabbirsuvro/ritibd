<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webcolor;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class WebcolorController extends Controller
{
    public function index()
    {
        $webcolor = Webcolor::first();

        if (!$webcolor) {
            $webcolor = Webcolor::create([
                'frontend_main_color'      => '#C8B185',
                'frontend_secondary_color' => '#5E1B2B',
                'backend_main_color'       => '#C8B185',
                'backend_secondary_color'  => '#5E1B2B',
                'backend_body_color'       => '#FFFFFF',
            ]);
        }

        return view('backEnd.webcolor.index', compact('webcolor'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'frontend_main_color'      => 'required',
            'frontend_secondary_color' => 'required',
            'backend_main_color'       => 'required',
            'backend_secondary_color'  => 'required',
            'backend_body_color'       => 'required',
        ]);

        $webcolor = Webcolor::firstOrFail();

        $webcolor->update([
            'frontend_main_color'      => $request->frontend_main_color,
            'frontend_secondary_color' => $request->frontend_secondary_color,
            'backend_main_color'       => $request->backend_main_color,
            'backend_secondary_color'  => $request->backend_secondary_color,
            'backend_body_color'       => $request->backend_body_color,
        ]);

        Toastr::success('Success', 'Website colors updated successfully');

        return redirect()->back();
    }
}
