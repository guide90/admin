<?php
namespace app\admin\controller;
use app\common\controller\AdminController;
use think\App;
use think\facade\View;

use think\facade\Db;
use think\facade\Request;
use think\facade\Session;
use think\facade\Env;
class Order extends AdminController {

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\CrmClientOrder();

    }

    //订单列表
    public function index(){
        if($this->request->isAjax()){
            if (input('selectFields')) {
                return $this->selectList();
            }
            list($page, $limit, $where,$sort) = $this->buildTableParames();
            $count = $this->model
                ->where($where)
                ->count();
            $list=[];
            if($count){
                $list = $this->model
                    ->where($where)
                    ->page($page, $limit)
                    ->order($sort)
                    ->select();
            }

            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
            ];
            return json($data);
        }
        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query("SELECT `name`,`jscol` FROM `{$prefix}system_field` WHERE `show`=1 AND `table`='crm_client_order' AND `jscol` is not null order BY `sort` ASC,id ASC");
        $fields_str='';
        foreach ($fields as $v){
            $fields_str.=$v['jscol'].',';
        }
        
        $this->app->view->engine()->layout(false);
        $fields_str=$this->display(trim($fields_str,','));

        $this->app->view->engine()->layout($this->layout);
        $fields_str=str_replace(['":"{"','"}"'],['":{"','"}'],$fields_str);

        $this->assignconfig('cols_fields',json_decode('['.$fields_str.']',true));

        //查询所有管理员（去除admin）
        $adminResult = Db::name('admin')->where('group_id','<>', 1)->field('admin_id,username')->select();
        View::assign('adminResult',$adminResult);

        $this->assignconfig('statusList',$this->model->getStatusList());
        return View::fetch();
    }

    //订单列表
    public function personindex(){
        if($this->request->isAjax()){
            if (input('selectFields')) {
                return $this->selectList();
            }
            list($page, $limit, $where,$sort) = $this->buildTableParames();
            $where[]=['pr_user','=',$this->admin['username']];
            $count = $this->model
                ->where($where)
                ->count();
            $list=[];
            if($count){
                $list = $this->model
                    ->where($where)
                    ->page($page, $limit)
                    ->order($sort)
                    ->select();
            }
            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
            ];
            return json($data);
        }
        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query("SELECT `name`,`jscol` FROM `{$prefix}system_field` WHERE `show`=1 AND `table`='crm_client_order' AND `jscol` is not null order BY `sort` ASC,id ASC");
        $fields_str='';
        foreach ($fields as $v){
            $fields_str.=$v['jscol'].',';
        }
        $this->app->view->engine()->layout(false);
        $fields_str=$this->display(trim($fields_str,','));

        $this->app->view->engine()->layout($this->layout);
        $fields_str=str_replace(['":"{"','"}"'],['":{"','"}'],$fields_str);

        $this->assignconfig('cols_fields',json_decode('['.$fields_str.']',true));

        //查询所有管理员（去除admin）
        $adminResult = Db::name('admin')->where('group_id','<>', 1)->field('admin_id,username')->select();
        View::assign('adminResult',$adminResult);

        $this->assignconfig('statusList',$this->model->getStatusList());
        return View::fetch();
    }




    protected function verifyFields($post){
        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query('SELECT `name`,`xsname`,`rule`,`msg`,`field` FROM `'.$prefix.'system_field` WHERE rule <> "" AND `edit`=1 AND `table`="crm_client_order" AND `editinput` is not null order BY `sort` ASC,id ASC');
        $rule=[];
        foreach ($fields as $v){
            $msg=!empty(trim($v['xsname']))?'|'.fy($v['xsname']):'|'.fy($v['name']);
            $ruleKey=$v['field'].$msg;
            $rule[$ruleKey]=str_replace('unique','unique:crm_client_order',str_replace(',','|',$v['rule']));
        }
        if($rule){
            $this->validater($post, $rule);
        }
    }
    //新建订单号
    public function add(){
        if($this->request->isPost()){
            
            $data=$this->request->post();
            $data=$this->param_to_str($data);
            $this->verifyFields($data);
            if(empty($data['pr_user'])){
                $data['pr_user'] = $this->admin['username'];
                $data['head_admin_id'] = $this->admin['admin_id'];
            }
            $data['create_time']=$data['update_time'] = time();
            $data['status'] = 0;


            Db::startTrans();
            try {
                $data=post_convert('crm_client_order',$data);
            $crmClientOrderModel=new \app\admin\model\CrmClientOrder();
            //$crmClientOrderModel->getTableFields() 获取表字段
               $customerInfo= \think\facade\Db::name('crm_customer')->field('name,phone')->where('id','=',$data['customer_id'])->find();
               if(empty($customerInfo)){
                   $this->error('Customer does not exist');
               }
                $data['cname']=$customerInfo['name'];
                $data['cphone']=$customerInfo['phone'];
                $data['orderno']=$this->model->getOrderNo();
                $data=array_intersect_key($data, array_flip($crmClientOrderModel->getTableFields()));
            $id=$crmClientOrderModel->insertGetId($data);

            if ($id){
                $tudo_id=Db::name('todo')->insertGetId([
                    'title'=>'Order review',
                    'event'=>'Add Order',
                    'todo_no'=>$data['orderno'],
//                    'mess'=>$this->admin['username'].'添加订单'.$data['orderno'],
//                    'url'=>myurl('admin/order/editAudit',['id'=>$id]),
                    'url'=>'order/editAudit.html?id='.$id,
                    'createtime'=>time(),
                    'result'=>'To be reviewed',
                    'admin_id'=>$this->admin['admin_id'],
                    'show_auth_group_id'=>actiongroup('Order/editAudit'),
                ]);
                $this->model->where('id','=',$id)->update(['tudo_id'=>$tudo_id]);
                $msg = ['code' => 1,'msg'=>fy('Submitted successfully').'！','data'=>[]];

            }else{
                $msg = ['code' => 1,'msg'=>fy('Submit failed').'！','data'=>[]];

            }
                Db::commit();
            return json($msg);
            } catch (\Exception $e) {
                Db::rollback();
                $this->error(fy('Save failed').':'.$e->getMessage());
            }
        }

        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query('SELECT `name`,`addinput` FROM `'.$prefix.'system_field` WHERE `edit`=1 AND `table`="crm_client_order" AND `addinput` is not null order BY `sort` ASC,id ASC');
        $fields_str='';
        foreach ($fields as $v){
            $fields_str.=trim($v['addinput']);
        }


        $this->app->view->engine()->layout(false);
        $fields_str=$this->display($fields_str,['row'=>[]]);
        $this->app->view->engine()->layout($this->layout);
        $this->assign('fields_str', $fields_str);


        $userlist = \think\facade\Db::name('admin')->where('group_id','<>', 1)->field('admin_id,username')->select();
        View::assign('userlist',$userlist);
        View::assign('username',$this->admin['username']);

        $customer_id=$this->request->param('customer_id',0,'intval');
        View::assign('orderno',$this->model->getOrderNo());
        View::assign('customer_id',$customer_id);
        return View::fetch();
    }
//我的订单编辑
    public function myedit(){
        $id=$this->request->param('id',0,'intval');
        if(!$id){
            $msg = ['code' => -200,'msg'=>fy('Wrong request parameters').'!','data'=>[]];
            return json($msg);
        }
        $result = $this->model ->where(['id' => $id])->where('pr_user','=',$this->admin['username'])->find();
        if(empty($result)){
            $msg = ['code' => -200,'msg'=>fy('The order does not exist').'！','data'=>[]];
            return json($msg);
        }
        if($result['status']!==-1){
            $msg = ['code' => -200,'msg'=>fy('The current order status cannot be edited'),'data'=>[]];
            return json($msg);
        }

        if($this->request->isPost()){

            $data=$this->request->post();
            $data=$this->param_to_str($data);
            $this->verifyFields($data);
            $data['update_time'] = time();
            $data['status'] = 0;
            unset($data['id']);

            $crmClientOrderModel=new \app\admin\model\CrmClientOrder();
            $data=post_convert('crm_client_order',$data);
            $customerInfo= \think\facade\Db::name('crm_customer')->field('name,phone')->where('id','=',$data['customer_id'])->find();
            if(empty($customerInfo)){
                $this->error('Customer does not exist');
            }
            $data['cname']=$customerInfo['name'];
            $data['cphone']=$customerInfo['phone'];
            $crmClientOrderModel->update($data,['id'=>$id],$crmClientOrderModel->getTableFields());;

            $tudo_id=Db::name('todo')->insertGetId([
                'title'=>'Order review',
                'event'=>'Edit Order',
                'todo_no'=>$data['orderno'],
//                'mess'=>$this->admin['username'].'编辑订单'.$data['orderno'],
//                'url'=>myurl('admin/order/editAudit',['id'=>$id]),
                'url'=>'order/editAudit.html?id='.$id,
                'createtime'=>time(),
                'result'=>'To be reviewed',
                'admin_id'=>$this->admin['admin_id'],
                'show_auth_group_id'=>actiongroup('Order/editAudit'),
            ]);
            $this->model->where('id','=',$id)->update(['tudo_id'=>$tudo_id]);
            $msg = ['code' => 1,'msg'=>fy('Edit successfully'),'data'=>[]];
            return json($msg);
        }

        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query('SELECT `name`,`editinput` FROM `'.$prefix.'system_field` WHERE `edit`=1 AND `table`="crm_client_order" AND `editinput` is not null order BY `sort` ASC,id ASC');
        $fields_str='';
        foreach ($fields as $v){
            $fields_str.=trim($v['editinput']);
        }
        $this->app->view->engine()->layout(false);
        $fields_str=$this->display($fields_str,['row'=>$result]);
        $this->app->view->engine()->layout($this->layout);
        $this->assign('fields_str', $fields_str);

        $userlist = \think\facade\Db::name('admin')->where('group_id','<>', 1)->field('admin_id,username')->select();
        View::assign('result',$result);
        View::assign('userlist',$userlist);

        View::assign('username',$this->admin['username']);
        return View::fetch('edit');
    }

    public function desc(){
        $id=$this->request->param('id',0,'intval');
        if(!$id){
            $msg = ['code' => -200,'msg'=>fy('Wrong request parameters').'!','data'=>[]];
            return json($msg);
        }
        $result = $this->model ->where(['id' => $id])->find();
        if(empty($result)){
            $msg = ['code' => -200,'msg'=>fy('The order does not exist').'！','data'=>[]];
            return json($msg);
        }


        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query('SELECT `name`,`editinput` FROM `'.$prefix.'system_field` WHERE `edit`=1 AND `table`="crm_client_order" AND `editinput` is not null order BY `sort` ASC,id ASC');
        $fields_str='';
        foreach ($fields as $v){
            $fields_str.=trim($v['editinput']);
        }
        $this->app->view->engine()->layout(false);
        $fields_str=$this->display($fields_str,['row'=>$result]);
        $this->app->view->engine()->layout($this->layout);
        $this->assign('fields_str', $fields_str);

        $userlist = \think\facade\Db::name('admin')->where('group_id','<>', 1)->field('admin_id,username')->select();
        View::assign('result',$result);
        View::assign('userlist',$userlist);

        View::assign('username',$this->admin['username']);
        return View::fetch('desc');
    }
    public function changeyewu(){
        if($this->request->isAjax()){
            $custphone = $this->request->post('cphone','','trim');
            if($custphone==''){
                $this->error(fy('客户手机号必须填写'));
            }
            $where=[];
            $where[] = ['phone','=',$custphone];
            $custinfo = Db::name('crm_customer')->field('*')->where($where)->find();
            if ($custinfo) {
                $res=$custinfo;
                    $res['code'] = 1;
                    $res['custname'] = $custinfo['name'];
                    $res['pr_user'] = $custinfo['pr_user'];
                    $res['contact'] = $custinfo['contact'];
                    $res['msg'] = fy('Client name').":".$custinfo['name'].",".fy('Salesman').":".$custinfo['pr_user'];

            }else{
                $res['code'] = 0;
                $res['msg'] = fy("It's useless to find the client information");
            }

            $this->success($res);
        }
    }
    //删除订单
    public function del(){
        $id = Request::param('id');
//        判断是不是管理员组做删除

            // 对应的客户修改状态
            $orderinfo = $this->model->field('customer_id')->where('id',$id)->find();
            $customer_id = $orderinfo['customer_id'];
            $updatearr = [];
            $updatearr['issuccess'] = 0;
        $C=\think\facade\Db::name('crm_client_order')->where([['customer_id','=',$customer_id],['status','=',1]])->count();
        if($C){
//            如果存在说明是已经成交的客户
            $updatearr['issuccess'] = 1;
        }
            Db::name('crm_customer')->where('id',$customer_id)->update($updatearr);
            $result = $this->model->where('id',$id)->delete();
        if ($result){
            $this->success(fy('Delete succeeded'));
        }else{
            $this->error(fy('Delete failed'));

        }

    }

    //我的订单删除
    public function mydel(){
        $id = Request::param('id');
         // 对应的客户修改状态
            $orderinfo = $this->model->field('customer_id')->where('id','=',$id)->where('pr_user','=',$this->admin['username'])->find();
            if(empty($orderinfo)){
                $this->error(fy('The order you want to delete does not exist, or does not belong to you'));
            }
            $customer_id = $orderinfo['customer_id'];
        $updatearr = [];
        $updatearr['issuccess'] = 0;
        $C=\think\facade\Db::name('crm_client_order')->where([['customer_id','=',$customer_id],['status','=',1]])->count();
        if($C){
//            如果存在说明是已经成交的客户
            $updatearr['issuccess'] = 1;
        }
            Db::name('crm_customer')->where('id',$customer_id)->update($updatearr);

        $result = \think\facade\Db::name('crm_client_order')->where('id',$id)->delete();
        if ($result){
            $this->success(fy('Delete succeeded'));
        }else{
            $this->error(fy('Delete failed'));

        }

    }

  

//    订单审核删除
    public function delAudit(){
        //        status 1 审核通过  -1审核不通过
        $id = Request::param('id',0,'intval');
        if(!$id){
            return json(['code' => -200,'msg'=>fy('Parameter error'),'data'=>[]]);
        }
        if($this->request->isAjax()){
            $status= Request::param('status',-1);
            $tudo_id= $this->request->post('tudo_id',0);
            if(!$tudo_id){
                return json(['code' => -200,'msg'=>fy('Parameter error'),'data'=>[]]);
            }
            $result_mess= $this->request->post('result_mess','','trim');
            $todoDate=[];
            if($status>0){
//            允许删除
                $customer_id = $this->model->where('id',$id)->value('customer_id');

                if($customer_id){
                    $updatearr = [];
                    $updatearr['issuccess'] = 0;
                    $C=\think\facade\Db::name('crm_client_order')->where([['customer_id','=',$customer_id],['status','=',1]])->count();
                    if($C){
//            如果存在说明是已经成交的客户
                        $updatearr['issuccess'] = 1;
                    }
                    Db::name('crm_customer')->where('id',$customer_id)->update($updatearr);
                }

                $result = $this->model->where('id',$id)->delete();
                if ($result){
                    $todoDate=['result'=>'同意删除','result_mess'=>$result_mess,'is_finish'=>1];
                    $msg = ['code' => 0,'msg'=>fy('Delete succeeded').'！','data'=>[]];
                }else{
                    $msg = ['code' => -200,'msg'=>fy('Delete failed').'！','data'=>[]];
                }
            }else{
                $todoDate=['result'=>'拒绝删除','result_mess'=>$result_mess,'is_finish'=>1];
                $this->model->where('id',$id)->update(['isdel'=>-1]);
                $msg = ['code' => 0,'msg'=>'拒绝删除成功！','data'=>[]];
            }
            if($todoDate){
                $todoDate['audittime']=time();
                $todoDate['reviewer']=$this->admin['username'];
                Db::name('todo')->where('id','=',$tudo_id)->update($todoDate);
            }
            return json($msg);
        }else{
            $result = $this->model ->where(['id' => $id])->find();
            View::assign('result',$result);
            $this->app->view->engine()->layout(false);
            return View::fetch();
        }


    }

    //    订单审核是否通过
    public function editAudit(){
        //        status 1 审核通过  -1审核不通过
        $id = Request::param('id',0,'intval');
        if(!$id){
            return json(['code' => 0,'msg'=>fy('Parameter error'),'data'=>[]]);
        }
        if($this->request->isAjax()){
            $status= Request::param('status',-1);
            $tudo_id= $this->request->post('tudo_id',0);
            if(!$tudo_id){
                return json(['code' => 0,'msg'=>fy('Parameter error'),'data'=>[]]);
            }
            $result_mess= $this->request->post('result_mess','','trim');


            $orderinfo = $this->model->where('id',$id)->find();
            if (empty($orderinfo)) {
                $msg = ['code' => 0,'msg'=>fy('订单不存在或已删除'),'data'=>[]];
                return json($msg);
            }
            if (trim($orderinfo['status']) != 0 ) {
                $msg = ['code' => 0,'msg'=>fy('The order has been approved'),'data'=>[]];
                return json($msg);
            }

            if($status>0){
                //        status 1 审核通过  -1审核不通过
                $updatearr = [];
                $updatearr['issuccess'] = 1;
                $updatearr['success_time'] = time();
//                成功成功的转成客户
                $updatearr['status'] = 1;
                Db::name('crm_customer')->where('id',$orderinfo['customer_id'])->update($updatearr);
                $result=$this->model->where('id',$id)->update(['status'=>1,'audit_feedback'=>$result_mess]);
                $todoDate=['result'=>'Approved','result_mess'=>$result_mess,'is_finish'=>1];
                $msg = ['code' => 1,'msg'=>fy('Submitted successfully'),'data'=>[]];
            }else{
                $result = $this->model->where('id',$id)->update(['status'=>-1,'audit_feedback'=>$result_mess]);
                $todoDate=['result'=>'The audit failed','result_mess'=>$result_mess,'is_finish'=>1];
                $msg = ['code' => 1,'msg'=>fy('Submitted successfully'),'data'=>[]];
            }
            if($todoDate && $result){
                $todoDate['audittime']=time();
                $todoDate['reviewer']=$this->admin['username'];
                Db::name('todo')->where('id','=',$tudo_id)->update($todoDate);
            }else{
                $msg = ['code' => 0,'msg'=>fy('Submit failed'),'data'=>[]];
            }
            return json($msg);
        }else{

            $result = $this->model ->where(['id' => $id])->find();
            $prefix=getDataBaseConfig('prefix');
            $fields=Db::query('SELECT `name`,`editinput` FROM `'.$prefix.'system_field` WHERE `edit`=1 AND `table`="crm_client_order" AND `editinput` is not null order BY `sort` ASC,id ASC');
            $fields_str='';
            foreach ($fields as $v){
                $fields_str.=trim($v['editinput']);
            }
            $this->app->view->engine()->layout(false);
            $fields_str=$this->display($fields_str,['row'=>$result]);
            $this->app->view->engine()->layout($this->layout);
            $this->assign('fields_str', $fields_str);
            View::assign('result',$result);

            return View::fetch();
        }
    }

    public function verify_orderno(){
        if($this->request->isPost()){
            $post=$this->request->post();
            if(empty($post['orderno'])){
                $msg = ['code' => -200,'msg'=>'订单号必须填写！','data'=>[]];
                return json($msg);
            }
            $where=[];
            if(!empty($post['id'])){
                $where[]=['id','<>',$post['id']];
            }
            $where[]=['orderno','=',$post['orderno']];
            $userExist = $this->model->field('orderno,pr_user')->where($where)->find();
            if ($userExist){
                $msg=fy('The current order number already exists').'！';
                $msg = ['code' => -200,'msg'=>$msg,'data'=>[]];
            }else{
                $msg = ['code' => 0,'msg'=>fy('Validation succeeded, adding is allowed')];
            }
            return json($msg);
        }
    }

    public function analytics(){
        if ($this->request->isAjax()) {

            $get = $this->request->get('', null, null);
            $filters = isset($get['filter']) && !empty($get['filter']) ? $get['filter'] : '{}';
            $filters = json_decode($filters, true);
            $month=empty($filters['month'])?date('Y-m'):$filters['month'];
            $uninx_time=strtotime( $month);
            $firstday = $uninx_time;
            $lastday = strtotime(date('Y-m-01 23:59:59', $uninx_time)." +1 month -1 day");



            //月度排名（名）、月目标（元）、已成交（元）、完成率（%）、已成交（单）、提成点（%），
            //管理员添加业绩设置权限。
            $prefix=config('database.connections.mysql.prefix');
            $where='';
            if(!empty($filters['username'])){
                $where.=" AND `username` LIKE '%{$filters['username']}%'";
            }

            $userlist=Db::query("SELECT o.*,a.admin_id,a.username,COALESCE(a.mubiao,0) mubiao,a.ticheng FROM {$prefix}admin a LEFT JOIN (SELECT SUM(`money`) AS money_month,COUNT( `id` ) AS number_month,SUM( `freight` ) AS freight_month,pr_user FROM `{$prefix}crm_client_order` WHERE `status` = 1 AND create_time between '{$firstday}' AND '{$lastday}' GROUP BY `pr_user` ORDER BY money_month DESC) o ON a.username=o.pr_user WHERE a.admin_id<>1 AND a.is_open=1 {$where} ORDER BY o.money_month DESC");


            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => count($userlist),
                'data'  => $userlist,
                'cur_date'=>date('Y-m',$uninx_time)
            ];
            return json($data);
        }
        return View::fetch();
    }

    public function export()
    {
        @ini_set("memory_limit",'-1');
        @ini_set('max_execution_time', '0');

        list($page, $limit, $where) = $this->buildTableParames();
//        只导出客户数据非公海数据
        $prefix=getDataBaseConfig('prefix');
        $fields=Db::query('SELECT `field`,`name`,`xsname`,`width`,`rule`,`formtype`,`option` FROM `'.$prefix.'system_field` WHERE (`export`=1 OR `show`=1) AND `table`="crm_client_order" order BY `sort` ASC,id ASC');
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();
        $i = 0;
        $str_fields='';
        $arr_fields=[];
        $fields=array_merge([
            ['field'=>'id','name'=>'ID','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'orderno','name'=>'订单号','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'cphone','name'=>'客户电话','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'pr_user','name'=>'负责人','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'money','name'=>'金额','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'freight','name'=>'运费','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'status','name'=>'订单状态','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'create_time','name'=>'订单创建时间','width'=>100,'rule'=>'','formtype'=>'','option'=>''],
            ['field'=>'update_time','name'=>'订单更新时间','width'=>100,'rule'=>'','formtype'=>'','option'=>'']
        ],$fields);
        foreach ($fields as $k => $v) {
            $name=!empty($v['xsname'])?$v['xsname']:$v['name'];
            if ($i >= 26) {
                $cell = chr(65 + $i / 26 - 1) . chr(65 + $i % 26);
            } else {
                $cell = chr(65 + $i);
            }
            $worksheet->getStyle($cell . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('cdf79e');
            $worksheet->getColumnDimension($cell)->setWidth($v['width'],'px');

                $str_fields=$str_fields.',`'.$v['field'].'`';


            $arr_fields[$cell]=$v;
            $worksheet->setCellValue($cell . '1', $name);
            $i++;
        }
        $str_fields=trim($str_fields,',');
        $line=1;

        $this->model->field($str_fields)
            ->where($where)
            ->order($this->sort)
            ->chunk(100, function ($items) use ( &$line, &$worksheet,$arr_fields) {
                $styleArray = array(
                    'font' => array(
                        'bold'  => false,
                        'color' => array('rgb' => '000000'),
                        'size'  => 12,
                        'name'  => 'Microsoft Yahei'
                    ));
                $items = $items->toArray();
                foreach ($items as $index => $item) {
                    $line++;
                    foreach ($arr_fields as $cell => $field) {
                        $value=$item[$field['field']];


                        if($field['formtype']==='datetime'){
                            if(is_numeric($value) && $value>0){
                                $value=date('Y-m-d H:i:s',$value);
                            }elseif(is_numeric($value) && $value<1){
                                $value='';
                            }
                        }elseif($field['formtype']==='date'){
                            if(is_numeric($value) && $value>0){
                                $value=date('Y-m-d',$value);
                            }elseif(is_numeric($value) && $value<1){
                                $value='';
                            }
                        }elseif(($field['formtype']==='select' || $field['formtype']==='radio') && is_numeric($value) && !empty(trim($field['option']))){
                            $option=explode(',',$field['option']);
                            $selectList=[];
                            foreach ($option as $v){
                                $vv=explode(':',$v);
                                if($vv){
                                    $selectList[trim($vv[0])]=trim($vv[1]);
                                }
                            }
                            if(isset($selectList[$value])){
                                $value= $selectList[$value];
                            }
                        }elseif($field['field']=='status'){
                            $value=$this->model->getStatusList()[$value]; //订单状态
                        }elseif($field['formtype']=='images' || $field['formtype']=='image'){
                            $value=str_replace("/upload/images/", $this->request->domain()."/upload/images/",$value);
                        }
                        $worksheet->setCellValue($cell . $line, $value.' ');
                        $worksheet->getStyle($cell . $line)->getNumberFormat()->setFormatCode('@');
                        $worksheet->getCell($cell . $line)->getStyle()->applyFromArray($styleArray);
                    }
                }
            });
        ob_end_clean();
        $title = date("YmdHis");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $title . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: cache, must-revalidate');
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        try {
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        } catch (\Exception $e) {
            echo $e->getMessage();
        }

        exit();
    }


   


}