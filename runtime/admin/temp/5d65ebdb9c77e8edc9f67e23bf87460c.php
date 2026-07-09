<?php /*a:2:{s:55:"/www/wwwroot/admin/app/admin/view/order/edit_audit.html";i:1681630988;s:53:"/www/wwwroot/admin/app/admin/view/layout/default.html";i:1683620908;}*/ ?>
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
    <form id="app-form" class="layui-form layuimini-form">
        <input type="hidden" id="id" name="id" lay-verify="required" value="<?php echo htmlentities($result['id']); ?>" class="layui-input">

        <input type="hidden" name="tudo_id" lay-verify="required" value="<?php echo input('tudo_id'); ?>" class="layui-input">
        <div class="form-readonly">
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Client mobile number'); ?></label>
            <div class="layui-input-block">
                <input type="text" id="cphone" name="cphone" lay-verify="required"  value="<?php echo htmlentities($result['cphone']); ?>" readonly  class="layui-input">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Order number'); ?></label>
            <div class="layui-input-block">
                <input type="text" class="layui-input" value="<?php echo htmlentities($result['orderno']); ?>" readonly>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Client name'); ?></label>
            <div class="layui-input-block">
                <input type="text"  class="layui-input" value="<?php echo htmlentities($result['cname']); ?>" readonly>
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Client Principal'); ?></label>
            <div class="layui-input-block">
                <input type="text"  class="layui-input" value="<?php echo htmlentities($result['pr_user']); ?>" readonly>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('amount'); ?></label>
            <div class="layui-input-block">
                <input type="text" class="layui-input" value="<?php echo htmlentities($result['money']); ?>" readonly>
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Freight'); ?></label>
            <div class="layui-input-block">
                <input type="text"  class="layui-input"  value="<?php echo htmlentities($result['freight']); ?>" readonly>
            </div>
        </div>

        <?php echo $fields_str; ?>

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy("Order Remarks"); ?></label>
            <div class="layui-input-block">
                <input type="text"  class="layui-input"  value="<?php echo htmlentities($result['remark']); ?>" readonly>
            </div>
        </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy("Operation action"); ?></label>
            <div class="layui-input-block">
                <input type="radio" name="status" value="1" title="<?php echo fy('Pass'); ?>" checked>
                <input type="radio" name="status" value="-1" title="<?php echo fy('not pass'); ?>">

            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Operating instructions'); ?></label>
            <div class="layui-input-block">
                <textarea placeholder="<?php echo fy('Please enter'); ?> <?php echo fy('Operating instructions'); ?>" class="layui-textarea" name="result_mess"></textarea>
                <tip><?php echo fy("If the review fails, it is recommended to fill in the operation instructions to facilitate the submitter to complete the submission information"); ?></tip>
            </div>

        </div>

        <div class="hr-line"></div>
        <div class="layui-form-item">
            <div class="layui-input-block">
                <button type="button" class="layui-btn"  lay-submit lay-filter="submit"><?php echo fy("Save"); ?></button>

            </div>
        </div>

    </form>
</div>
</body>
</html>