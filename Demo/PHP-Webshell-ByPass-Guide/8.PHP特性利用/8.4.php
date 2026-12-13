<?php
// 8.4 SHA1函数强类型绕过：构造两个SHA1值相同的不同字符串（shattered.io碰撞对）
// Payload见手册 8.4 节（%25PDF-1.3 开头的两组URL编码字符串）
if (isset($_GET['sum1']) and isset($_GET['sum2'])) {
    if ((string)$_GET['sum1'] !== (string)$_GET['sum2']) {
        if (sha1($_GET['sum1']) === sha1($_GET['sum2']))
            die("sum1 的SHA1值等于 sum2 的SHA1值，恭喜你成功绕过！");
    }else
            print '错误';
}

?>
