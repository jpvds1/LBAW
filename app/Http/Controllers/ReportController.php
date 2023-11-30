<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\Report;

class ReportController extends Controller
{
    public function showUserReportForm()
    {
        return view('pages.reportuser');
    }


    public function createUserReport(Request $request)
    {
        Report::create([
            'reason' => $request->reason,
            'date' => date('Y-m-d'),
            'target' => "user",
            'idUser' => $request->iduser,
            'idreporter' => Auth::user()->getId()
        ]);
    }

    public function createProjectReport(Request $request)
    {
        Report::create([
            'reason' => $request->reason,
            'date' => date('Y-m-d'),
            'target' => "project",
            'idproject' => $request->idproject,
            'idreporter' => Auth::user()->getId()
        ]);
    }
}
