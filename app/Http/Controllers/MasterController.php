<?php

namespace App\Http\Controllers;

use App\Models\Master;

class MasterController extends Controller
{
    public function index()
    {
        $masters = Master::query()
            ->where('is_active', true)
            ->get();

        return view('masters.index', compact('masters'));
    }
}
