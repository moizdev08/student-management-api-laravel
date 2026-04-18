<?php

namespace App\Http\Controllers;

use App\Models\Student;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //Get Student
    public function index(Request $request)
{
    $query=Student::query();

    //Search by name or email
    if($request->has('search')){
    $query->where(function ($q) use ($request){
    $q->where('name','like','%'. $request->search. '%')
    ->orWhere('email','like','%'. $request->search. '%');
    });
}
    
    //Pagination(custom limit)
    $perPage=$request->get('per_page',5);
    $students= $query->paginate($perPage);
    
    return response()->json([
        'status'=>'success',
        'data'=> $students
    ],200);
    
    }

    //Create Student
    public function store(Request $request)
    {
        $validated= $request->validate([
            'name'=>'required|string|max:255',
            'age'=>'required|integer',
            'email'=>'required|email|unique:students'
        ]);
        
        $student=Student::create($validated);

        return response()->json([
        'status'=>'success',
        'data'=> $student
    ],201);
    
    }
    //Get single student
    public function show($id)
    {
        $student=Student::find($id);

        if(!$student){
            return response()->json([
        'status'=>'error',
        'message'=>'Student not found'
    ],404);
    
        }
        
        return response()->json([
        'status'=>'success',
        'data'=> $student
    ],200);
    
    }
    //Update Student
    public function update(Request $request, $id){
        $student=Student::find($id);

        if(!$student){
            return response()->json([
        'status'=>'error',
        'message'=>'Student not found'
    ],404);
    
        }
        
        $validated=$request->validate([
            'name'=>'sometimes|string|max:255',
            'age'=>'sometimes|integer',
            'email'=>'sometimes|email|unique:students,email,' . $id
        ]);
        
        $student->update($validated);
        
        return response()->json([
        'status'=>'success',
        'data'=> $student
    ],200);
}

    //Delete Student
    public function destroy($id)
    {
        $student=Student::find($id);

        if(!$student){
            return response()->json([
        'status'=>'error',
        'message'=>'Student not found'
    ],404);
        }

        $student->delete();

        return response()->json([
            'status'=>'success',
            'message'=>'Student Deleted Successfully'
        ],200);
    }
}
