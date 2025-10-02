<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galer;

class GaleriController extends Controller
{
    public function galeri(){
        $data = Galer::all();
        return view("galeri", compact('data'));
    }
}
