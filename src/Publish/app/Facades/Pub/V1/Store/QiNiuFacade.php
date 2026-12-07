<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-17 12:19:11
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 02:25:51
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Facades/Pub/V1/Store/QiNiuFacade.php
 */

namespace App\Facades\Pub\V1\Store;

use Illuminate\Support\Facades\Facade;


//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see  \App\Services\Facade\Pub\V1\Store\QiNiuFacadeService
 */
#[DocNote('七牛云门面')]
class QiNiuFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "QiNiuFacade";
    }

     #[DocParams('七牛云上传文件',['filePath'=>['type'=>'string','note'=>'文件路径'],'savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'array','note'=>'上传结果']])]
    public static function uploadFile(string $filePath, string $savePath)
    {
        return self::getFacadeRoot()->uploadFile($filePath, $savePath);
    }

     #[DocParams('获取私有空间的链接',['savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'string','note'=>'私有访问链接']])]
    public static function getPrivateFileUrl(string $savePath)
    {
        return self::getFacadeRoot()->getPrivateFileUrl($savePath);
    }

    #[DocParams('获取公有链接',['savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'string','note'=>'公有访问链接']])]
    public static function getPublicFileUrl(string $savePath)
    {
        return self::getFacadeRoot()->getPublicFileUrl($savePath);
    }
}
