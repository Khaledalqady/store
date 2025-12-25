<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PagesController extends Controller
{
    public function index()
    {
        Cache::put('cachekey', 'this should be a cache key', now()->addDay());

        Cache::forever('cachekey2', 'this is another cache key');

       if(Cache::has('cachekey2')){
        dd('Cache key exists');
        
       }

        dd(Cache::get('cachekey2'));

        return view('index');
    }
}
