<?php /*a:2:{s:49:"/www/wwwroot/admin/app/admin/view/order/desc.html";i:1778418653;s:53:"/www/wwwroot/admin/app/admin/view/layout/default.html";i:1683620908;}*/ ?>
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
    <form class="layui-form layui-form-pane form-readonly">

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Client mobile number'); ?></label>
            <div class="layui-input-block">
                <input type="text" id="cphone" name="cphone" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Client mobile number'); ?>" class="layui-input" value="<?php echo htmlentities($result['cphone']); ?>" readonly>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Order number'); ?></label>
            <div class="layui-input-block">
                <input type="text" id="orderno" name="orderno" lay-verify="required|orderno_unqiue"  placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Order number'); ?>" class="layui-input" value="<?php echo htmlentities($result['orderno']); ?>" readonly>
            </div>
        </div>
    
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Client Principal'); ?></label>
            <div class="layui-input-block">
                <input type="text" readonly id="pr_user" name="pr_user" lay-verify="required" value="<?php echo htmlentities($result['pr_user']); ?>" class="layui-input">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('amount'); ?></label>
            <div class="layui-input-block">
                <input type="text" id="money" name="money"  placeholder="<?php echo fy('Please enter'); ?>金额" class="layui-input" value="<?php echo htmlentities($result['money']); ?>">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">快递单号</label>
            <div class="layui-input-block">
                <input type="text" id="freight" name="freight"  placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Freight'); ?>" class="layui-input" value="<?php echo htmlentities($result['freight']); ?>">
            </div>
        </div>
        <?php echo $fields_str; ?>
        <div class="layui-form-item">
            <label class="layui-form-label">产品说明</label>
            <div class="layui-input-block">
                <textarea placeholder="<?php echo fy('Please enter'); ?>备注信息" class="layui-textarea" name="remark"><?php echo htmlentities($result['remark']); ?></textarea>
            </div>
        </div>
    </form>
</div>
</body>
</html>