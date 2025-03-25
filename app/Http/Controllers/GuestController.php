<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.index');
    }
}

