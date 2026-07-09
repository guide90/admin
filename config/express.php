<?php
//快递配置
return [
    'url'=>'https://kzexpress.market.alicloudapi.com/api-mall/api/express/query',
    'appcode'=>'a793a6d2c26c48c0894ff9dfd24e316a',
//     WAIT_ACCEPT  待揽收
// ACCEPT 已揽收
// TRANSPORT 运输中
// DELIVERING 派件中
// AGENT_SIGN 已代签收
// SIGN 已签收
// FAILED  包裹异常
    'express_status'=>  [
        'WAIT_ACCEPT'       =>  '待揽收',
        'ACCEPT'            =>  '已揽收',
        'TRANSPORT'         =>  '运输中',
        'DELIVERING'        =>  '派件中',
        'AGENT_SIGN'        =>  '已代签收',
        'SIGN'              =>  '已签收',
        'FAILED'            =>  '包裹异常',
        ],
];
