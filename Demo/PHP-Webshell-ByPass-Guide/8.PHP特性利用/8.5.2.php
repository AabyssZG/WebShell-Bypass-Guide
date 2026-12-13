<?php
// 8.5.2 preg_match 数组绕过：preg_match() 无法处理数组
// 绕过Payload: ?num[]=1
if(isset($_GET['num'])) {
	$num = $_GET['num'];
	if(preg_match("/[0-9]/", $num)) {
		die("No Number!");
	}
	if(intval($num)) {
		echo 'Yes!';
	}
}

?>
