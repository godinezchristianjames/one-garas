<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class RepairJobController extends Controller {
    public function index() {
        return view('jobs.index');
    }

    public function store(Request $request) {
        return response()->json(['success' => true]);
    }

    public function show($job) {
        return view('jobs.show');
    }

    public function edit($job) {
        return view('jobs.edit');
    }

    public function update(Request $request, $job) {
        return back()->with('success', 'Job updated');
    }

    public function updateStatus(Request $request, $job) {
        return response()->json(['success' => true]);
    }

    public function addPart(Request $request, $job) {
        return response()->json(['success' => true]);
    }
}
