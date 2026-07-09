<?php
//QQ1500203929
use think\facade\Route;

//Route::rule('plugins/:pluginsname/:pluginscontrol/:pluginsaction','Plugins/index');
//Route::rule('plugins/:pluginsname/:pluginscontrol/:pluginsaction',\app\route\PluginsDispatch::class);
//plugins/wechat/admin/account/index
//Route::rule(':pluginsname/:pluginsgroup/:pluginscontrol/:pluginsaction',\app\route\PluginsDispatch::class)->middleware(\think\middleware\SessionInit::class);
Route::rule(':pluginsname/:pluginsgroup/:pluginscontrol/:pluginsaction',\app\route\PluginsDispatch::class)->middleware(\think\middleware\SessionInit::class);


