<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::middleware('web')->group(function () {

    
    Route::get('/', function (Request $request) {
        $attendances = $request->session()->get('attendances', []);
        return view('attendance', compact('attendances'));
    });

    
    Route::post('/add', function (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
        ]);

        $attendances = $request->session()->get('attendances', []);
        $id = count($attendances) > 0 ? end($attendances)['id'] + 1 : 1;

        $attendances[] = [
            'id' => $id,
            'name' => $request->name,
            'course' => $request->course,
            'time_in' => date('h:i:s A'), 
            'time_out' => ''
        ];

        $request->session()->put('attendances', $attendances);
        return redirect('/');
    });

   
    Route::get('/edit/{id}', function ($id, Request $request) {
        $attendances = $request->session()->get('attendances', []);
        $record = collect($attendances)->firstWhere('id', $id);

        if (!$record) return redirect('/');

        return view('edit_attendance', compact('record'));
    });

    
    Route::post('/update/{id}', function ($id, Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'time_out' => 'nullable'
        ]);

        $attendances = $request->session()->get('attendances', []);

        foreach ($attendances as &$a) {
            if ($a['id'] == $id) {
                $a['name'] = $request->name;
                $a['course'] = $request->course;
                $a['time_out'] = $request->time_out ? date('h:i A', strtotime($request->time_out)) : '';
            }
        }

        $request->session()->put('attendances', $attendances);
        return redirect('/');
    });

   
    Route::get('/delete/{id}', function ($id, Request $request) {
        $attendances = $request->session()->get('attendances', []);
        $attendances = array_filter($attendances, fn($a) => $a['id'] != $id);
        $request->session()->put('attendances', array_values($attendances));

        return redirect('/');
    });

});


