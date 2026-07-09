<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Hangye extends AdminController { protected $sort = ["\x73\x6f\x72\164" => "\101\x53\x43", "\x69\144" => "\x44\x45\123\x43"]; public function __construct(App $app) { goto nfNyd; jlnJE: $this->model = new \app\admin\model\CrmHangye(); goto PTBa9; nfNyd: parent::__construct($app); goto jlnJE; PTBa9: $this->assign("\x67\x65\x74\x53\164\141\x74\165\163\x4c\151\163\164", $this->model->getStatusList()); goto bN7Cq; bN7Cq: } }
