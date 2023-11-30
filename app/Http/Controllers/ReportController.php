<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Report;

class ReportController extends Controller
{
    public function createUserReport(Request $request)
    {
        Report::create([
            'reason' => $request->date,
            'date' => date('Y-m-d'),
            'target' => "user",
            'idUser' => $request->iduser,
            'idreporter' => Auth::user()->getId()
        ]);
    }

    public function createProjectReport(Request $request)
    {
        Report::create([
            'reason' => $request->date,
            'date' => date('Y-m-d'),
            'target' => "project",
            'idproject' => $request->idproject,
            'idreporter' => Auth::user()->getId()
        ]);
    }
}
