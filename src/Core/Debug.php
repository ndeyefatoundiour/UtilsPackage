<?php

namespace App\Core;

class Debug {
   
    public static function dump($variable): void {
        echo "<pre>";
        var_dump($variable);
        echo "</pre>";
    }

    
    public static function dd($variable): void {
        self::dump($variable);
        
        die();
    }
}
