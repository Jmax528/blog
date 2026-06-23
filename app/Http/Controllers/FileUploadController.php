<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function upload(Request $request) {
        $request->validate([

            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $file = $request->file('file');
        $path = $request->file('file')->store('uploads', 'public');

        return "File uploaded successfully.";
    }

    public function show($filename) {
        $url = Storage::url("uploads/{$filename}");
        return view('admin.blogs.index', ['url' => $url]);

    }
}
