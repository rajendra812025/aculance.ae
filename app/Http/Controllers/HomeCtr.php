<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class HomeCtr extends Controller
{
    public function index()
        {      
            return view('index');
        }
    public function contact()
        {      
            return view('contact');
        }
    public function about()
        {      
            return view('about');
        }
}