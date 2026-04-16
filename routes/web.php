<?php

//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Route;

//Route::get('/files', function () {
//    $path = storage_path('app/private');
//    return scandir($path); // ❌ Directory Indexing
//});

//Route::get('/view-file', function (Request $request) {
//    $file = $request->input('file');

//    $path = storage_path('app/private' . $file); // ❌ Unsafe

//    if (!file_exists($path)) {
//        return "File not found";
//    }

//    return file_get_contents($path); // ❌ Vulnerable
//});

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/secure-files', function () {
    // ✅ Only allowed files
    return ['file1.txt', 'file2.txt'];
});

Route::get('/secure-view-file', function (Request $request) {
    $file = $request->input('file');

    $allowedFiles = ['file1.txt', 'file2.txt'];

    // ✅ Step 1: Validate filename format
    if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $file)) {
        return response("Invalid filename", 400);
    }

    // ✅ Step 2: Whitelist check
    if (!in_array($file, $allowedFiles)) {
        return response("Unauthorized", 403);
    }

    // ✅ Step 3: Safe file access
    if (!Storage::exists('private/' . $file)) {
        return "File not found";
    }

    return Storage::get('private/' . $file);
});