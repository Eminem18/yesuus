<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;

use App\Http\Controllers;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function employee(){
        return view('backend/employee');
    }

}
