<?php

namespace App\Http\Controllers;

use App\Models\CustomLink;
use Illuminate\Http\Request;

class CustomLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /* The line `return CustomLink::all()-;` in the `index` method of the `CustomLinkController` is
        attempting to return all records from the `CustomLink` model. However, there seems to be a
        syntax error with the dash `-` after `all()`, which will cause a syntax error in PHP. */
        return CustomLink::where('is_active', true)->orderBy('order')->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomLink $customLink)
    {
        return $customLink;
    }
}
