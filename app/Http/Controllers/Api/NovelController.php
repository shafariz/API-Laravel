<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Novel;

class NovelController extends Controller
{
    public function index()
    {
        return response()->json(Novel::all());
    }
}