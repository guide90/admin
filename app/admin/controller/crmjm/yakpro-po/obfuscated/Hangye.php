<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Hangye extends AdminController { protected $sort = ["\x73\157\162\164" => "\x41\123\103", "\x69\x64" => "\x44\x45\123\x43"]; public function __construct(App $app) { goto wRnfW; wRnfW: parent::__construct($app); goto CAAth; P1O0K: $this->assign("\147\145\164\x53\164\x61\164\x75\163\x4c\151\163\x74", $this->model->getStatusList()); goto E6Txn; CAAth: $this->model = new \app\admin\model\CrmHangye(); goto P1O0K; E6Txn: } }
