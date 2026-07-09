<?php
/*   __________________________________________________
    |   特别注意：请勿将本系统用于法规政策不允许的用途。      |
    |              on 2.0.14                         |
    |      PHP建站问题处理，PHP技术支持QQ1500203929        |
    |__________________________________________________|
*/
 namespace app\admin\controller\crm; use app\common\controller\AdminController; use think\App; class RecordType extends AdminController { protected $sort = ["\163\157\162\164" => "\x41\x53\x43", "\x69\144" => "\104\105\x53\103"]; public function __construct(App $app) { goto LdxoM; LdxoM: parent::__construct($app); goto ARwK8; ARwK8: $this->model = new \app\admin\model\CrmRecordType(); goto cVAbO; cVAbO: $this->assign("\x67\x65\x74\x53\x74\141\164\x75\x73\114\151\x73\164", $this->model->getStatusList()); goto TXAmA; TXAmA: } }
