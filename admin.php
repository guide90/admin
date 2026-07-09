<?php


namespace think;

define('IS_ROOT_ACCESS', true);


// 引入公共入口文件
require './vendor/autoload.php';

// 执行HTTP应用并响应
$http = (new App())->http;
$response = $http->name('admin')->run();
$response->send();
$http->end($response);
