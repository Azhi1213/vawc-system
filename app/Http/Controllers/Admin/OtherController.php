<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BPO; // Import if needed

class AnotherController extends Controller
{
    public function method()
    {
        $bpo = new BPO(); // Now it should work
    }
}