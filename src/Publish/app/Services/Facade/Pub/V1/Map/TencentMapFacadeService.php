<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-14 14:53:46
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 02:22:16
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Services/Facade/Pub/V1/Map/TencentMapFacadeService.php
 */

namespace App\Services\Facade\Pub\V1\Map;

use Illuminate\Support\Facades\Cache;
use App\Exceptions\Common\CommonException;
use App\DTOs\Pub\V1\Phone\System\Map\GetLocationRegionByH5DTO;
use YouHuJun\Tool\App\Facades\V1\Map\Tencent\TencentMapFacade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;


/**
 * @see \App\Facades\Pub\V1\Map\TencentMapFacade
 */
#[DocNote('腾讯地图门面服务')]
class TencentMapFacadeService
{
    #[DocParams('测试方法')]
    public function test()
    {
        echo "TencentMapFacadeService test";
    }

    #[DocParams('通过H5获取位置信息',['requestDTO'=>['type'=>'\App\DTOs\Pub\V1\Phone\System\Map\GetLocationRegionByH5DTO','note'=>'H5位置请求DTO'],'return'=>['type'=>'array','note'=>'位置信息结果']])]
    public function getLocationRegionByH5(GetLocationRegionByH5DTO $requestDTO)
    {
        $result = code(config('common_code.GetLocationRegionByH5TencentMapError'));

        //维度
        $latitude = $requestDTO->latitude;
        //经度
        $longitude = $requestDTO->longitude;


        $key = trim(Cache::get('tencent.map.key'));

        if (!$key) {
            throw new CommonException('TencentMapNoKeyError');
        }

        $regionUrl = trim(Cache::get('tencent.map.api.regionUrl'));

        if (!$regionUrl) {
            throw new CommonException('TencentMapApiRegionUrlError');
        }

        $config = [
            'key' => $key,
            'regionUrl' => $regionUrl
        ];

        $locationData = [
            'latitude' => $latitude,     // 纬度
            'longitude' => $longitude    // 经度
        ];

        $result = TencentMapFacade::getLocationRegionByH5($config, $locationData);

        return $result;
    }
}
