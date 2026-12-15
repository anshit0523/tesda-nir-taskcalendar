<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    /**
     * Show the create personnel form.
     */
    public function index()
    {
        return view('admin.personnel.index');
    }
}