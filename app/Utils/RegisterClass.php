<?php namespace App\Utils;

use Illuminate\Support\Str;
use File;

class RegisterClass 
{
    public static function boot($namespace, $path)
    {        
        $interfaces = File::allFiles(app_path($path));        
        foreach ($interfaces as $interface) 
        {            
            $interfaceName = $interface->getBasename('.php');
            if (Str::startsWith($interfaceName, 'I')) 
            {
                $nameInterface = self::renderClassSource($namespace, $path, $interfaceName);                
                $nameClass = self::renderClassSource($namespace, $path, Str::substr($interfaceName, 1));
                if (self::isInterface($nameInterface) && self::isClass($nameClass)) 
                {             
                    app()->bind($nameInterface, $nameClass);
                }
            }
        }
    }

    private static function renderClassSource($namespace, $path, $fileName): string
    {
        return sprintf("%s%s%s%s%s", $namespace, DIRECTORY_SEPARATOR, $path, DIRECTORY_SEPARATOR, $fileName);
    }

    private static function isClass($name) 
    {
        return class_exists($name);
    }
    
    private static function isInterface($name) 
    {
        $interface = new \ReflectionClass($name);
        $response = $interface->isInterface();
        unset($interface);
        return $response;
    }
}