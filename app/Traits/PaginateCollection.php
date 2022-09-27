<?php
namespace App\Traits;

trait PaginateCollection {

    public function scopePaginateData($query, $request)
    {
        $query->when($request->is_active, function($query) use($request){
            $query->where('is_active', $request->boolean('is_active'));
        })->when($request->type, function($query) use($request){
            $query->where('type', $request->input('type'));
        });
        return $query->latest()->paginate($request->page_size ?? 10);
    }
}
