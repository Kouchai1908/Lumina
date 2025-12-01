<?php

namespace App\Controllers;

class Courses extends BaseController
{

    //English
    public function index()
    {
       
        return view('course_eng/index.php');
    }

    public function modules()
    {
        return view('course_eng/modules.php');
    }

    //Indonesian
    public function index_idn()
    {
        return view('course_idn/index.php');
    }
    
    public function modules_idn()
    {
        return view('course_idn/modules.php');
    }


    //Tetum
    public function index_tetum()
    {
        return view('course_tetum/index.php');
    }
    
    public function modules_tetum()
    {
        return view('course_tetum/modules.php');
    }


    //Portuguese
    public function index_pt()
    {
        return view('course_pt/index.php');
    }   

    public function modules_pt()
    {
        return view('course_pt/modules.php');
    }
}
