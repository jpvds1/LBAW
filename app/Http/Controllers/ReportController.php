<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;


use App\Models\Report;

class ReportController extends Controller
{
    public function showReports()
    {
        $reports = Report::all();
        Log::info("o eclipse devia morrer");
        return view('pages.reports', ['reports' => $reports]);
    }


    public function createUserReport(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:400'
        ]);

        $this->authorize('createUserReport', Report::class);

        Report::create([
            'reason' => $request->reason,
            'date' => date('Y-m-d'),
            'target' => "user",
            'iduser' => $request->iduser,
            'idreporter' => Auth::user()->getId()
        ]);

        return redirect('user/'.strval($request->iduser))->withSuccess('You have reported this user');
    }

    public function createProjectReport(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:400'
        ]);

        $this->authorize('createProjectReport', Report::class);

        Report::create([
            'reason' => $request->reason,
            'date' => date('Y-m-d'),
            'target' => "project",
            'idproject' => $request->idproject,
            'idreporter' => Auth::user()->getId()
        ]);

        return redirect('project/'.strval($request->idproject))->withSuccess('You have reported this project');
    }
}
