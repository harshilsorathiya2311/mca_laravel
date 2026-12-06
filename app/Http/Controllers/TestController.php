<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function fetch()
    {
        $students = DB::table('students')->get();

        return view('fetch_record', compact('students'));
    }

    public function add()
    {
        return view('add_record');
    }

    public function store(Request $request)
    {
        DB::table('students')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        return redirect()->route('fetch');
    }

    public function edit($id)
    {
        $student = DB::table('students')->where('id', $id)->first();

        return view('edit_record', compact('student'));
    }

    public function update(Request $request, $id)
    {
        DB::table('students')->where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        return redirect()->route('fetch');
    }

    public function delete($id)
    {
        DB::table('students')->where('id', $id)->delete();
        return redirect()->route('fetch');
    }
}
