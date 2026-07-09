<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class Rank extends AdminController { protected $sort = ["\x73\157\162\164" => "\x41\123\103", "\151\x64" => "\104\105\x53\x43"]; public function __construct(App $app) { goto cQSv2; cQSv2: parent::__construct($app); goto iEUXx; iEUXx: $this->model = new \app\admin\model\CrmRank(); goto MW1dg; MW1dg: $this->assign("\147\145\164\123\x74\x61\x74\165\163\x4c\151\x73\164", $this->model->getStatusList()); goto MOpRF; MOpRF: } }
