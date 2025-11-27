<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // You can fetch reports here and pass to view
        return view('reports.index');
    }
}
