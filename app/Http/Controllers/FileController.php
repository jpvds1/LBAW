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
    static $diskName = 'public';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
    ];

    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    public static function defaultAsset(String $type) {
        return Storage::url($type . '/' . self::$default);
    }
    
    private static function getFileName (String $type, int $userId) {
            
        $fileName = null;
        switch($type) {
            case 'profile':
                $fileName = User::find($userId)->image;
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
            return Storage::url($type . '/' . $fileName);
        }
    
        
        return self::defaultAsset($type);
    }

    static function upload(Request $request) {

        
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();
    
        
        $fileName = $file->hashName();
    
        
        $file->storeAs($type, $fileName, self::$diskName);
        
        return $fileName;
    }

    static function delete(String $image){
        if (Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }
    }
    
    
}
