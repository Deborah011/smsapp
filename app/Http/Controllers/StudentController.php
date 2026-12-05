<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index($name){
        return $name.",you are welcome to Laravel class";
    }
    public function getStudent(){
        return "This is to get all students";
    }

    public function home(){
        return view('home');
    }

    public function login(){
        return view('login');
    }
    
    public function studentResult(){
        return redirect(route('noaccess'));
    }

    public function dashboard(){
        return view('student.dashboard');
    }

}
