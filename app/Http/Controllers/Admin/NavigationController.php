<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navigation;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Navigation::latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['bail', 'required'],
            'url' => ['bail', 'url', 'required'],
            'is_active' => ['bail', 'boolean']
        ]);

        Navigation::create($validated);
        return response()->json([
            "status" => true,
            "message" => "Navigation Created"
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Navigation $navigation)
    {
        return $navigation;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Navigation $navigation)
    {
        $validated = $request->validate([
            'title' => ['bail', 'required'],
            'url' => ['bail', 'url', 'required'],
            'is_active' => ['bail', 'boolean']
        ]);

        $navigation->update($validated);
        return response()->json([
            "status" => true,
            "message" => "Navigation Updated"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Navigation $navigation)
    {
        $navigation->delete();
        return response()->json([
            "status" => true,
            "message" => "Navigation Deleted"
        ]);
    }
}
