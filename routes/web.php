<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout');
});


Route::get('/home', function () {
    return view('home');
});

Route::get('/students', function () {

    $students = [
        [
            'id' => 1,
            'name' => 'Ali',
            'course' => 'IT',
            'yearLevel' => '1st Year',
        ],
        [
            'id' => 2,
            'name' => 'Sara',
            'course' => 'CS',
            'yearLevel' => '2nd Year',
        ],
    ];

    return view('students.index', compact('students'));
});

Route::get('/students/create', function () {
    return view('students.create');
});