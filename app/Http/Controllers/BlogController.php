<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function home(){
        return view('index');
    }
    public function about(){
        return view('about');
    }
    public function blogs(){
        return view('blogs');
    }
    public function post(){
        return "Post";
    }
}
