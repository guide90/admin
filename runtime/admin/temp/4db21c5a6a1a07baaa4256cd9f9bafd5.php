<?php /*a:2:{s:56:"/www/wwwroot/admin/app/admin/view/system/config/add.html";i:1683815942;s:53:"/www/wwwroot/admin/app/admin/view/layout/default.html";i:1683620908;}*/ ?>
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
        
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Variable Title'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="name" id="name" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Variable Title'); ?>" value="">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Variable name'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="field" id="field" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Variable name'); ?>" value="">
            </div>
            <div class="layui-input-block">
                <div class="layui-form-mid layui-word-aux"><?php echo fy('Must start with an English letter, followed by supported numbers and _'); ?></div>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Group Name'); ?></label>
            <div class="layui-input-block">
                <select name="identification" class="layui-select" lay-search>

                   <?php
$groupLst=\think\facade\Db::name('system_config_group')->field('name,identification')->where('status','=',1)->select();
                    foreach($groupLst as $v){
?>
                    <option value="<?php echo htmlentities($v['identification']); ?>"><?php echo fy($v['name']); ?></option>
<?php } ?>
                </select>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Default value'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="value" class="layui-input"  placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Default value'); ?>" value="">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Description'); ?></label>
            <div class="layui-input-block">
                <textarea name="describe" style="height: 50px;" class="layui-textarea"  placeholder="<?php echo fy('Please enter'); ?><?php echo fy('The field form description'); ?>"></textarea>
            </div>
        </div>
        <div class="layui-form-item layui-form-text">
            <label class="layui-form-label"><?php echo fy('Remark'); ?></label>
            <div class="layui-input-block">
                <textarea name="remark" rows="2"  class="layui-textarea" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('note information'); ?>"></textarea>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Sort'); ?></label>
            <div class="layui-input-block">
                <input type="number" name="sort" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Sort'); ?> <?php echo fy('Value'); ?>" value="100">
            </div>
            <div class="layui-input-block">
                <div class="layui-form-mid layui-word-aux"><?php echo fy('The smaller the sorting value, the higher the ranking'); ?></div>
            </div>
        </div>
        <div class="layui-form-item  layui-row layui-col-xs12">
            <label class="layui-form-label required"><?php echo fy('form types'); ?></label>
            <div class="layui-input-block">
                <select name="formtype" class="layui-select" lay-search>

                    <?php foreach($allData as $key=>$vo): ?>
                    <option value="<?php echo htmlentities($key); ?>"><?php echo fy($vo); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Options'); ?></label>
            <div class="layui-input-block">
                <textarea type="text" id="option" name="option" class="layui-input" lay-reqtext="<?php echo fy('Please enter'); ?><?php echo fy('Options'); ?>" placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Options'); ?>" ></textarea>
                <tip><?php echo fy('The form type is a single choice box, a multiple choice box, or a drop-down box. Example: 0: close, 1: open'); ?></tip>
            </div>
        </div>




        <div class="hr-line"></div>
        <div class="layui-form-item text-center">
            <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit><?php echo fy('Confirm'); ?></button>
                        <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm"><?php echo fy('Reset'); ?></button>
        </div>

    </form>
</div>
</body>
</html>