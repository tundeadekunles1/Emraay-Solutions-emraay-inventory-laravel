<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeatureGuideController extends Controller
{
    /**
     * Show the feature guide page
     */
    public function index()
    {
        return view('feature-guide');
    }
}