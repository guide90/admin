<?php

// [ 应用入口文件 ]
namespace think;
define('IS_ROOT_ACCESS', true);
if (!is_file(dirname(__DIR__) .'/config/install.lock') && stripos($_SERVER['REQUEST_URI'],'/install/')!==0 ) {
    header("location:/install.php");
    exit;
}

// 引入公共入口文件
require __DIR__.'/core.php';
require __DIR__ . '/../vendor/autoload.php';

// 执行HTTP应用并响应
$http = (new App())->http;

$response = $http->name('plugins')->run();

$response->send();

$http->end($response);
