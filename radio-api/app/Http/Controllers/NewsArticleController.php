<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsArticleController extends Controller
{
    public function index()
    {
        return response()->json(['news' => []]);
    }

    public function show($id)
    {
        return response()->json(['news' => 'detalle']);
    }
}