<?php


// [ 应用入口文件 ]
namespace think;
//header("Access-Control-Allow-Origin: *");
// 是否是开发者模式


// 引入公共入口文件

require __DIR__ . '/../vendor/autoload.php';

// 执行HTTP应用并响应
$http = (new App())->http;

$response = $http->name('admin')->run();

$response->send();

$http->end($response);
