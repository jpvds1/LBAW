<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Image as Image;

class FileController extends Controller
{
    static $default = 'default.png';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
    ];

    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    

    static function upload(Request $request) {

        
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();
    
        
        $filename = $file->hashName();
        
        $path = Storage::put("public/profile", $file);
        
        return $filename;
    }

    static function delete(String $image){
        Storage::delete('public/profile/'.$image);
    }
    
    
}
