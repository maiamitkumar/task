<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;

class CustomersController extends Controller
{
    public function index(Request $request) {
        $search = $request->input('search');

        $query = Customers::query();

        if (! empty($search)) {
            $query->where('number', 'like', '%' . $search . '%')
                ->orWhere('first_name', 'like', '%' . $search . '%');
        }

        $outputs = $query->orderBy('date_n_time')->paginate(10);

        return view('index', compact('outputs', 'search'));
    }

    public function reset() {
        return redirect()->route('outputs.reset');
    }
}
