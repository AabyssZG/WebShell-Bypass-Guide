<?php
//1.5 foreach()：foreach 语法结构提供了遍历数组的简单方式
$arr = array(1,2,3,4);
//用foreach来处理$arr
foreach($arr as $k=>$v) {
    $arr[$k] = 2 * $v;
}
print_r($arr);    //Array ( [0] => 2 [1] => 4 [2] => 6 [3] => 8 )

?>
