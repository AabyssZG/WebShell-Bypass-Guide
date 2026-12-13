<?php
// 8.5.1 preg_match /m 绕过：多行匹配时出现换行符 %0a 会被当做两行处理，只匹配第1行
// Payload: ?sum=php%0aAabyssZG
preg_match('/^php$/im',$sum);

?>
