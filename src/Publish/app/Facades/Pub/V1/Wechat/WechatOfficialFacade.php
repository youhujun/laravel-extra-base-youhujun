<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-07 10:25:15
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 10:35:24
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Wechat/WechatOfficialFacade.php
 */

namespace App\Facades\Pub\V1\Wechat;

use Illuminate\Support\Facades\Facade;


//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Wechat\WechatOfficialFacadeService
 */
class WechatOfficialFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "WechatOfficialFacade";
    }
}
