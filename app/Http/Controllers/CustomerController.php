<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class CustomerController extends Controller {
    public function index() {
        return view('customers.index');
    }

    public function store(Request $request) {
        return response()->json(['success' => true]);
    }

    public function show($customer) {
        return view('customers.show');
    }

    public function update(Request $request, $customer) {
        return back()->with('success', 'Customer updated');
    }
}
