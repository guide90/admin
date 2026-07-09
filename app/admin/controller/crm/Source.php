<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Source extends AdminController { protected $sort = ["\x73\157\x72\164" => "\x41\x53\103", "\x69\144" => "\x44\105\123\x43"]; protected $selectWhere = ["\163\x74\x61\164\x75\163" => 1]; public function __construct(App $app) { goto iB4gE; tCZgp: $this->assign("\x67\x65\x74\x53\x74\x61\x74\x75\x73\x4c\151\163\x74", $this->model->getStatusList()); goto aMLAb; VOcvT: $this->model = new \app\admin\model\CrmSource(); goto tCZgp; iB4gE: parent::__construct($app); goto VOcvT; aMLAb: } }
