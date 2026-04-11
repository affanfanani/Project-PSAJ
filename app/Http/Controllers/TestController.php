<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function test()
{
    dd(env('SUPABASE_URL'), env('SUPABASE_KEY'));
}
}
