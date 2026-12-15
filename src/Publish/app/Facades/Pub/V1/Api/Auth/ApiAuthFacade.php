<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-02-20 21:34:03
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 00:51:07
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Api/Auth/ApiAuthFacade.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 */

namespace App\Facades\Pub\V1\Api\Auth;

use Illuminate\Support\Facades\Facade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Api\Auth\ApiAuthFacadeService
 */
#[DocNote('API认证门面')]
class ApiAuthFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "ApiAuthFacade";
    }

    #[DocParams('获取临时凭证', ['url' => ['type' => 'string', 'note' => '请求地址'], 'serviceFlag' => ['type' => 'string', 'note' => '服务标识'], 'return' => ['type' => 'string|bool', 'note' => '响应结果']])]
    public static function getAccessToken(string $url, string $serviceFlag): string|bool
    {
        return self::getFacadeRoot()->getAccessToken($url, $serviceFlag);
    }

    #[DocParams('验证签名', ['validated' => ['type' => 'array', 'note' => '校验后的数据'], 'return' => ['type' => 'void']])]
    public static function verifySign(array $validated)
    {
        return self::getFacadeRoot()->verifySign($validated);
    }

    #[DocParams('获取临时凭证', ['bizPrefix' => ['type' => 'string', 'note' => '业务前缀'], 'return' => ['type' => 'string', 'note' => '临时凭证']])]
    public static function getTempToken(string $bizPrefix): string
    {
        return self::getFacadeRoot()->getTempToken($bizPrefix);
    }
}
