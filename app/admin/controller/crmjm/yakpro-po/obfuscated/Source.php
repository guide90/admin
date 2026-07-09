<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Source extends AdminController { protected $sort = ["\163\157\x72\164" => "\101\123\103", "\x69\144" => "\x44\105\123\103"]; protected $selectWhere = ["\163\x74\141\164\165\x73" => 1]; public function __construct(App $app) { goto EG_WY; WJJaa: $this->assign("\147\x65\x74\x53\x74\x61\x74\x75\163\x4c\151\163\164", $this->model->getStatusList()); goto pCtKs; EG_WY: parent::__construct($app); goto wjQ0z; wjQ0z: $this->model = new \app\admin\model\CrmSource(); goto WJJaa; pCtKs: } }
