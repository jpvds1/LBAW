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
    static $diskName = 'test';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif']
    ];


    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    private static function defaultAsset(String $type) {
        return asset($type . '/' . self::$default);
    }
    
    private static function getFileName (String $type, int $id) {
            
        $fileName = null;
        switch($type) {
            case 'profile':
                $fileName = User::find($id)->image;
                break;
            }
    
        return $fileName;
    }
    
    static function get(String $type, int $userId) {

        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }
    
        $fileName = self::getFileName($type, $userId);
        if ($fileName) {
            return asset($type . '/' . $fileName);
        }
    
        return self::defaultAsset($type);
    }

    static function upload(Request $request) {

        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();
    
        $fileName = $file->hashName();
    
        $request->file->storeAs($type, $fileName, self::$diskName);
        return $fileName;
    }
    
    

    static function delete(String $image){
        // Specify the path to the file within the public disk
        $filePath = public_path('profile/' . $image);

        // Delete the file
        if (file_exists($filePath)) {
            unlink($filePath);
        }   
    }
    
    
}
