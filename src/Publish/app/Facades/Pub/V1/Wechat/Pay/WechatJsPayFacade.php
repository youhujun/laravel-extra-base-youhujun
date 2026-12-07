<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-12 09:52:28
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 10:35:40
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Wechat/Pay/WechatJsPayFacade.php
 */

namespace App\Facades\Pub\V1\Wechat\Pay;

use Illuminate\Support\Facades\Facade;


//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Wechat\Pay\WechatJsPayFacadeService
 */
class WechatJsPayFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "WechatJsPayFacade";
    }
}
