<?php /*a:2:{s:53:"/www/wwwroot/admin/app/admin/view/business/index.html";i:1680656756;s:53:"/www/wwwroot/admin/app/admin/view/layout/default.html";i:1683620908;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo htmlentities($system['name']); ?>后台管理</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="renderer" content="webkit">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!--[if lt IE 9]>
    <script src="/public/static/js/html5.min.js"></script>
    <script src="/public/static/js/respond.min.js"></script>
    <![endif]-->
    <link rel="stylesheet" href="/public/static/admin/css/public.css?v=<?php echo htmlentities($config['VERSION']); ?>" media="all">
    <script>
        window.CONFIG =<?php echo json_encode($config,320); ?>;
    </script>
    <?php
$lang=\think\facade\Lang::getLangSet();
if($lang=='en-us'){
$l='_en';
 }else{
$l='';
} ?>
    <script src="/public/static/plugs/layui-v2.7.6/layui<?php echo htmlentities($l); ?>.js" charset="utf-8"></script>
    <script src="/public/static/plugs/require-2.3.6/require.js" charset="utf-8"></script>
    <script src="/public/static/config-admin.js" charset="utf-8"></script>
    <link rel="stylesheet" href="/public/static/plugs/lay-module/layuimini/layuimini.css" media="all">
    <link rel="stylesheet" href="/public/static/plugs/lay-module/layuimini/themes/default.css" media="all">
    <style id="layuimini-bg-color">
    </style>
</head>
<body>
<div class="layuimini-container">
    <div class="layuimini-main">
        <div class="layui-tab" lay-filter="nav-tabs-index">
            <ul class="layui-tab-title">
                <li class="layui-this" data-value="1" data-field="scope"><?php echo fy("It's mine"); ?></li>
                <li  data-value="2" data-field="scope"><?php echo fy('Subordinate'); ?></li>
                <li  data-value="3" data-field="scope"><?php echo fy('All'); ?></li>
                <li  data-value="10" data-field="scope"><?php echo fy('To be followed'); ?></li>
                <li  data-value="11" data-field="scope"><?php echo fy('Followed up today'); ?></li>
                <li  data-value="12" data-field="scope"><?php echo fy('Never followed up'); ?></li>
            </ul>
        </div>
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-add="<?php echo auth('business/add'); ?>"
               data-auth-edit="<?php echo auth('business/edit'); ?>"
               data-auth-delete="<?php echo auth('business/delete'); ?>"
               data-auth-record_add="<?php echo auth('business.record/add'); ?>"
               lay-filter="currentTable">
        </table>
    </div>
</div>
</body>
</html>