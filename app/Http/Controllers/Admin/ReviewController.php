<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReviewTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ReviewResource;
use App\Models\CustomerReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class ReviewController extends Controller
{
    private $relationalModel;
    public function __construct(){
        $this->relationalModel = ['product:id,name,image', 'user:id,name', 'planType:id,name,image'];
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = CustomerReview::query()->with($this->relationalModel);

        $query->when($request->enum('review_status', ReviewTypeEnum::class), function($q)use($request){
            $q->where('review_status', ReviewTypeEnum::from($request->review_status));
        })
        ->when($request->boolean('is_active'), fn($q) => $q->where('is_active', $request->status));

        $reviews = $query->latest()->paginate(10);
        return ReviewResource::collection($reviews);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(CustomerReview $review)
    {
        return ReviewResource::make($review->load($this->relationalModel));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CustomerReview $review)
    {
        $validated = $request->validate([
            'review_status' => ['bail', 'required', new Enum(ReviewTypeEnum::class)],
            'is_active' => ['bail', 'nullable', 'boolean']
        ]);

        $review->update($validated);
        return response()->json([
            'status' => true,
            "message" => "Review Updated"
        ]);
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
