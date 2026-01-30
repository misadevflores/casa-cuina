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
        return CustomLink::all();
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomLink $customLink)
    {
        return $customLink;
    }
}
