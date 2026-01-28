<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class democontroller extends Controller
{
  public function demo()
{
    return view('demo'); // blade file ka naam same rahega
}


}
