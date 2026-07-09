<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class RecordType extends AdminController { protected $sort = ["\163\x6f\x72\x74" => "\101\x53\103", "\x69\144" => "\x44\x45\x53\x43"]; public function __construct(App $app) { goto iuFn9; iuFn9: parent::__construct($app); goto rsJxx; cyxod: $this->assign("\147\145\164\123\x74\141\164\x75\163\x4c\151\163\164", $this->model->getStatusList()); goto lKN8b; rsJxx: $this->model = new \app\admin\model\CrmRecordType(); goto cyxod; lKN8b: } }
