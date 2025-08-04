<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class AdminController extends Controller
{
    public function index()
    {
        $reports = Report::with('user', 'jenisTindakan')->latest()->get();
        return view('admin.dashboard', compact('reports'));
    }

}
