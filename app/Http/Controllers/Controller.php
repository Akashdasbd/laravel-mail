<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function uniqueFileName ($file = null){
        if($file){
            $uniqueName = md5(rand(100,10000)). "_". time().".".$file->getClientOriginalExtension() ;
        }else{
            $uniqueName = md5(rand(100,10000)."_").time()."_". str_shuffle("abcdefghijklmnopqrstuvwxyz");

        }
        return $uniqueName;
    }

    protected function fileUpload ($file = null, $path = "media"){
        if($file){
            $fileName = $this->uniqueFileName($file);
            $file->move(public_path($path),$fileName);
            return $fileName;
        }
        return false;
    }
}
