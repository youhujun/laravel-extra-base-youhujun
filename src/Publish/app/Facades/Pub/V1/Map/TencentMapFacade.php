<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-14 14:53:46
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 02:22:10
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Map/TencentMapFacade.php
 */

namespace App\Facades\Pub\V1\Map;

use Illuminate\Support\Facades\Facade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

use App\DTOs\Pub\V1\Phone\System\Map\GetLocationRegionByH5DTO;


/**
 * @see \App\Services\Facade\Pub\V1\Map\TencentMapFacadeService
 */
#[DocNote('腾讯地图门面服务')]
class TencentMapFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "TencentMapFacade";
    }

    #[DocParams('通过H5获取位置信息',['requestDTO'=>['type'=>'\App\DTOs\Pub\V1\Phone\System\Map\GetLocationRegionByH5DTO','note'=>'H5位置请求DTO'],'return'=>['type'=>'array','note'=>'位置信息结果']])]
    public static function getLocationRegionByH5(GetLocationRegionByH5DTO $requestDTO)
    {
        return self::getFacadeRoot()->getLocationRegionByH5($requestDTO);
    }
}
