<?php

namespace App\Controllers;

class Student extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'   => 'Student Assignment',
            'heading' => 'Welcome to the Student Page',
            'message' => 'This page successfully implements the Controller and View concepts in CodeIgniter 4.'
        ];

        return view('student_view', $data);
    }
}
