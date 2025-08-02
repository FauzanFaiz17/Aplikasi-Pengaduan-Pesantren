<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class PelaporController extends Controller
{
    public function index()
    {
        $reports = Report::where('user_id', auth()->id())->latest()->get();
        return view('pelapor.dashboard', compact('reports'));
    }

}
