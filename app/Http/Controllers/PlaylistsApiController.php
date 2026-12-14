<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaylistsApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->playlists()->with('tracks')->get()
        );
    }
}
