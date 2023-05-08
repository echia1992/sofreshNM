<?php

namespace App\Traits;

trait PaginateCollection
{
    public function scopePaginateData($query, $request, $option = 'latest')
    {
        $query->when($request->is_active, function ($query) use ($request) {
            $query->where('is_active', $request->boolean('is_active'));
        })->when($request->type, function ($query) use ($request) {
            $query->where('type', $request->input('type'));
        })->when($request->slug, function ($query) use ($request) {
            $query->where('slug', $request->input('slug'));
        })->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%'.$request->search.'%');
        });

        return $this->returnPattern($query, $option, $request);
    }

    public function returnPattern($query, $option, $request)
    {
        if ($option === 'latest') {
            return $query->latest()->paginate($request->page_size ?? 10);
        }

        if ($option === 'random') {
            return $query->inRandomOrder()->paginate($request->page_size ?? 10);
        }
    }
}
