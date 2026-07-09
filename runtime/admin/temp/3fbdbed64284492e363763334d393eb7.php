<?php /*a:2:{s:51:"/www/wwwroot/admin/app/admin/view/business/add.html";i:1672148340;s:53:"/www/wwwroot/admin/app/admin/view/layout/default.html";i:1683620908;}*/ ?>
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
<style>
    #table-pro tr td input{min-width: 70px;}
    [v-cloak]{display: none;}
</style>
<div class="layuimini-container" id="app" v-cloak>
    <form id="app-form" class="layui-form layuimini-form">
        
        <div class="layui-form-item">
            <label class="layui-form-label">客户</label>
            <div class="layui-input-block">
                <input type="text" name="business[customer_id]" data-toggle="selectPage" class="layui-input" data-source="<?php echo url('crm.customer/selectpage'); ?>"  data-field="name"  data-format-item="{name}"  data-primary-key="id"  placeholder="<?php echo fy('Please select'); ?>商机对应客户" data-params='{"custom[status]":1,"custom[pr_user]":"<?php echo htmlentities($admin['username']); ?>"}'  lay-verify="required" >
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy("Opportunity Name"); ?></label>
            <div class="layui-input-block">
                <input type="text" name="business[name]" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?> <?php echo fy('Opportunity Name'); ?>" value="">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"> <?php echo fy('Budget amount'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="business[money]" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?> <?php echo fy('Budget amount'); ?>" value="0.00">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"> <?php echo fy('Next follow-up time'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="business[next_time]" class="layui-input" lay-verify="required" placeholder="<?php echo fy('Please enter'); ?> <?php echo fy('Next follow-up time'); ?>" data-date="yyyy-MM-dd HH:mm" value="" >
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label"><?php echo fy('Estimated transaction date'); ?></label>
            <div class="layui-input-block">
                <input type="text" name="business[deal_time]" class="layui-input"  placeholder="<?php echo fy('Please enter'); ?><?php echo fy('Estimated transaction date'); ?>" data-date="yyyy-MM-dd HH:mm" value="">
            </div>
        </div>
        <div class="layui-form-item layui-form-text">
            <label class="layui-form-label"><?php echo fy('Remark'); ?></label>
            <div class="layui-input-block">
                <textarea name="business[remark]" class="layui-textarea"  placeholder="<?php echo fy('Please enter'); ?>备注" style="min-height:50px;"></textarea>
            </div>
        </div>
<div style="padding:9px 15px;">
   <div class="clear">
       产品明细
       <a class="layui-btn layui-btn-normal layui-btn-sm" style="float: right;" href="javascript:void(0);" id="select-pro"><i class="fa fa-plus"></i>新增产品</a>
   </div>
    <table class="layui-table" id="table-pro">
        <thead>
        <tr>
            <th>序号</th>
            <th><?php echo fy('Product name'); ?></th>
            <th><?php echo fy('Specifications'); ?></th>
            <th><?php echo fy('Model'); ?></th>
            <th>成本</th>
            <th>售价</th>
            <th style="width: 90px;">数量</th>
            <th style="width: 90px;">折扣</th>
            <th>销售金额</th>
            <th><?php echo fy('Remark'); ?></th>
            <th>录入时间</th>
            <th>管理</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(item,index) in pro_list" :key="index+1">
            <td>{{index+1}}<input type="hidden" :value="item.product_id" :name="'product['+(index+1)+'][product_id]'"></td>
            <td><input type="hidden" :value="item.name" :name="'product['+(index+1)+'][product_extend][name]'">{{item.name}}</td>
            <td><input type="hidden" :value="item.specification" :name="'product['+(index+1)+'][product_extend][specification]'">{{item.specification}}</td>
            <td><input type="hidden" :value="item.model" :name="'product['+(index+1)+'][product_extend][model]'">{{item.model}}</td>
            <td><input type="hidden" :value="item.cost_price" :name="'product['+(index+1)+'][product_extend][cost_price]'">{{item.cost_price}}</td>
            <td><input class="layui-input" :name="'product['+(index+1)+'][sale_price]'"  type="text" v-model="item.sale_price"></td>
            <td><input class="layui-input" :name="'product['+(index+1)+'][nums]'"  type="text" v-model="item.nums"></td>
            <td><input class="layui-input" :name="'product['+(index+1)+'][discount]'"  type="text" v-model="item.discount"></td>
            <td>{{item.sale_price*item.nums-item.discount}}</td>
            <td><input  class="layui-input" :name="'product['+(index+1)+'][remark]'" type="text" v-model="item.remark"></td>
            <td>{{entryTime(index)}}</td>
            <td><a class="layui-btn layui-btn-danger layui-btn-xs" @click="removePro(index)"><?php echo fy('Delete'); ?></a></td>
        </tr>
        </tbody>
    </table>
    <div class="total-pro" style="text-align: center">
        <?php echo fy('Total cost'); ?>：<span class="red">{{getTotal.cost_sum}}</span>  <?php echo fy('Total price'); ?>：<span class="red">{{getTotal.sale_sum}}</span>  <?php echo fy('Total quantity'); ?>：<span class="red">{{getTotal.nums_sum}}</span>  <?php echo fy('Total discount'); ?>：<span class="red">{{getTotal.discount_sum}}</span>  <?php echo fy('Final total amount'); ?>：<span class="red">{{getTotal.real_sale_sum}}</span>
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