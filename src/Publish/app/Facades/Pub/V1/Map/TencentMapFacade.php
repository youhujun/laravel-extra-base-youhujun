<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-14 14:53:46
 * @LastEditors: youhujun 2900976495@qq.com
 * @LastEditTime: 2024-07-14 14:54:09
 * @FilePath: \App\Facades\Pub\V1\Map\TencentMapFacade.php
 */

namespace App\Facades\Pub\V1\Map;

use Illuminate\Support\Facades\Facade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Map\TencentMapFacadeService
 */
class TencentMapFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "TencentMapFacade";
    }
}
