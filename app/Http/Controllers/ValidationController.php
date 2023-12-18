<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidationController extends Controller
{
    public static function validateUrl(string $iduser = null, string $idproject = null, string $idtask = null)
    {
        if($iduser != null && $idproject == null && $idtask == null){
            $rules = [
                'iduser' => 'numeric'
            ];
        
            $data = [
                'iduser' => $iduser
            ];
            
        } elseif($iduser == null && $idproject != null && $idtask == null) {
            $rules = [
                'idproject' => 'numeric'
            ];
        
            $data = [
                'idproject' => $idproject,
            ];
        } elseif($iduser == null && $idproject != null && $idtask != null) {
            $rules = [
                'idproject' => 'numeric',
                'idtask' => 'numeric'
            ];
        
            $data = [
                'idproject' => $idproject,
                'idtask' => $idtask
            ];
        } else {
            $rules = [
                'iduser' => 'numeric',
                'idproject' => 'numeric',
                'idtask' => 'numeric'
            ];
        
            $data = [
                'iduser' => $iduser,
                'idproject' => $idproject,
                'idtask' => $idtask
            ];

        }

        $validator = Validator::make($data, $rules);
    
        return $validator->fails();
    }
}
