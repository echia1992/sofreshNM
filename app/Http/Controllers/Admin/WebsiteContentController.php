<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;

class WebsiteContentController extends Controller
{

    function __construct(private WebsiteContent $websiteContent)
    {
        
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $content = $this->websiteContent->get();
        return $content;
       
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
            'contents' => ['bail', 'required', 'array'],
            'contents.*.section' => ['bail', 'required'],
            'contents.*.text' => ['bail', 'required'],
            'contents.*.image_url' => ['bail', 'required', 'url'] 
        ]);

        $websiteContent = $this->websiteContent->first();

        if($websiteContent){
            $websiteContent->update($validated);
        }
        else {
            $this->websiteContent->create($validated);
        }

        return response()->json([
            "status" => true,
            "message" => "Website Content Created",
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(WebsiteContent  $websiteContent)
    {
        return $websiteContent;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
