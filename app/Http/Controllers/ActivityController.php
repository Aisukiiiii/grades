<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Activity; 

class ActivityController extends Controller
{
    public function store(Request $request, Subject $subject) 
    {
        $data = $request->validate([
            'type' => 'required|string',
            'grade' => 'required|numeric|min:0|max:10',
            'date' => 'required|date',
            'comment' => 'nullable|string'
        ]);

        $subject->activities()->create($data);

        return back()->with('success', 'Nota agregada correctamente.');
    }

    public function destroy(Activity $activity) 
    {
        $activity->delete();
        return back();
    }
}
