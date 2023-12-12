<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\DirectMessage;

class DirectMessageController extends Controller
{
    public function showDMs()
    {
        $user = Auth::user();
        

    }
}
