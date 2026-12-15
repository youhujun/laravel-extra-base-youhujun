<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-03-04 03:11:02
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 01:17:29
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Api/Request/ApiRequestFacade.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 * 使用示例:
 *
$url = config('shardmap_api_url.SyncMapData');

$params = ['shardInfo' => $shardInfo,'modelData' => ['account_name' => $userObject->account_name]];

ApiRequestFacade::decoder($userUid, $url, $params, $originServiceFlag = 'youhu-base');

 */

namespace App\Facades\Pub\V1\Api\Request;

use Illuminate\Support\Facades\Facade;
//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Api\Request\ApiRequestFacadeService
 *
 */
#[DocNote('API请求处理门面')]
class ApiRequestFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "ApiRequestFacade";
    }

    #[DocParams('解码并执行API请求',['user_uid'=>['type'=>'string','note'=>'用户唯一标识'],'url'=>['type'=>'string','note'=>'请求的API地址'],'paramsArray'=>['type'=>'array','note'=>'请求参数数组，每个参数值将被AES加密'],'originServiceFlag'=>['type'=>'string','note'=>'服务标识，默认为youhu-base'],'return'=>['type'=>'string','note'=>'API请求的原始响应结果'],'throws'=>['type'=>'CommonException','note'=>'当服务标识为空时抛出异常']])]
    public static function decoder(string $user_uid, string $url, array $paramsArray, string $originServiceFlag = 'youhu-base'):string
    {
        return static::getFacadeRoot()->decoder($user_uid, $url, $paramsArray, $originServiceFlag);
    }
}
