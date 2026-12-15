<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-12 13:12:32
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 02:26:32
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Wechat/Pay/WechatJsPayDecryptFacade.php
 */

namespace App\Facades\Pub\V1\Wechat\Pay;

use Illuminate\Support\Facades\Facade;


//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Wechat\Pay\WechatJsPayDecryptFacadeService
 */
#[DocNote('微信js支付回调解密门面')]
class WechatJsPayDecryptFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "WechatJsPayDecryptFacade";
    }

    #[DocParams('将微信支付回调解密', ['notifyData' => ['type' => 'mixed', 'note' => '微信支付回调通知数据'], 'return' => ['type' => 'array', 'note' => '解密后的回调数据']])]
    public static function decryptData(mixed $notifyData)
    {
        return self::getFacadeRoot()->decryptData($notifyData);
    }
}
