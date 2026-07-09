<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Status extends AdminController { protected $sort = ["\x73\157\162\x74" => "\x41\123\103", "\x69\144" => "\104\x45\123\103"]; public function __construct(App $app) { goto bszRO; bszRO: parent::__construct($app); goto cVBad; fnsLC: $this->assign("\147\145\164\123\x74\141\164\x75\x73\x4c\151\163\x74", $this->model->getStatusList()); goto Z50hq; cVBad: $this->model = new \app\admin\model\CrmStatus(); goto fnsLC; Z50hq: } }
