<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Status extends AdminController { protected $sort = ["\163\x6f\x72\x74" => "\x41\x53\x43", "\151\144" => "\104\x45\123\x43"]; public function __construct(App $app) { goto EEL9L; rWaxG: $this->assign("\147\x65\164\x53\x74\x61\x74\x75\x73\x4c\x69\x73\164", $this->model->getStatusList()); goto YPyEL; wpNj9: $this->model = new \app\admin\model\CrmStatus(); goto rWaxG; EEL9L: parent::__construct($app); goto wpNj9; YPyEL: } }
