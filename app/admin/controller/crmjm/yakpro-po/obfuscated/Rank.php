<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Rank extends AdminController { protected $sort = ["\x73\157\162\164" => "\101\123\x43", "\x69\144" => "\104\105\x53\103"]; public function __construct(App $app) { goto efu37; efu37: parent::__construct($app); goto TcfrV; P33GI: $this->assign("\x67\145\x74\123\x74\141\164\165\x73\x4c\x69\x73\164", $this->model->getStatusList()); goto LuErX; TcfrV: $this->model = new \app\admin\model\CrmRank(); goto P33GI; LuErX: } }
