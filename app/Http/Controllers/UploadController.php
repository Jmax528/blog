<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UploadController extends Controller
{


}

class userUploadValidator {
    public function rules() {
        return [
            'file' => ['required', 'image', 'max:2048'],
        ];
    }



    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
    }
}
