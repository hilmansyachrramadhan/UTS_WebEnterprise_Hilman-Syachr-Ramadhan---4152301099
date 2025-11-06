<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtsController extends Controller
{
    public function page1()
    {
        return view('uts.page1');
    }

    public function page2()
    {
        return view('uts.page2');
    }
}