<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->string('search') . '%');
        }

        return response()->json([
            'data' => $query->latest()->paginate(10),
        ]);
    }
}
