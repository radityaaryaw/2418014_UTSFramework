<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class BerandaController extends Controller
{
    public function index(){
        $news = News::all();
        return view('layouts.user.master', compact('news'));
    }
}
