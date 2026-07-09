<?php
declare (strict_types = 1);

namespace app\command;

use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\input\Option;
use think\console\Output;
use app\admin\model\CrmClientOrder;

class Express extends Command
{
    protected function configure()
    {
        // 指令配置
        $this->setName('app\command\express')
            ->setDescription('the app\command\express command');
    }

    protected function execute(Input $input, Output $output)
    {
        $config_status = config('express.express_status');
        
        $order_list = CrmClientOrder::where('status',1)->whereRaw(" expressNo !='' and (expressstatus ='' or (expressstatus != '已代签收' and expressstatus != '已签收' and expressstatus != '包裹异常')) ")->select()->toArray();
        foreach ($order_list as $order)
        {
            if( !empty($order['expressNo']) )
            {
                $result = queryExpress($order['expressNo']);
                if( $result['status'] == true )
                {
                    $status = empty($config_status[$result['data']['logisticsStatus']])?$result['data']['logisticsStatus']:$config_status[$result['data']['logisticsStatus']];
                    CrmClientOrder::where('id',$order['id'])->update(['expressstatus'=>$status]);
                    
                }
            }
        }
        // 指令输出
        $output->writeln('end express task');
    }
}
