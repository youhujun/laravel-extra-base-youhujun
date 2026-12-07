<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-17 12:19:11
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 01:19:38
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Services/Facade/Pub/V1/Store/QiNiuFacadeService.php
 */

namespace App\Services\Facade\Pub\V1\Store;

use Illuminate\Support\Facades\Cache;
use App\Exceptions\Common\CommonException;
use YouHuJun\Tool\App\Facades\V1\Store\QiNiuFacade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;


/**
 * @see \App\Facades\Pub\V1\Store\QiNiuFacade
 */
#[DocNote('七牛云服务')]
class QiNiuFacadeService
{
    #[DocParams('测试方法')]
    public function test()
    {
        echo "QiNiuFacadeService test";
    }

    #[DocParams('七牛云AccessKey')]
    private string $accessKey;
    #[DocParams('七牛云SecretKey')]
    private string $secretKey;
    #[DocParams('七牛云Bucket空间名')]
    protected string $bucket;

    #[DocParams('七牛云Auth认证对象')]
    protected object $auth;
    #[DocParams('上传凭证')]
    protected string $uploadToken;
    #[DocParams('CDN访问域名')]
    protected string $cdnUrl;


    #[DocParams('构造函数：初始化七牛云配置')]
    public function __construct()
    {
        $this->accessKey = trim(Cache::get('qiniu.accessKey'));

        if (!$this->accessKey) {
            throw new CommonException('QiNiuAccessKeyError');
        }

        $this->secretKey = trim(Cache::get('qiniu.secretKey'));

        if (!$this->secretKey) {
            throw new CommonException('QiNiuSecretKeyError');
        }


        $this->bucket = trim(Cache::get('qiniu.bucket.default'));

        if (!$this->bucket) {
            throw new CommonException('QiNiuDefaultBucketError');
        }


        $this->cdnUrl = trim(Cache::get('qiniu.cdnUrl'));


        if (! $this->cdnUrl) {
            throw new CommonException('QiNiuCdnUrlError');
        }


        QiNiuFacade::init(
            $this->accessKey,
            $this->secretKey,
            $this->cdnUrl,
            7200  // 上传凭证有效期(秒)
        );
    }

    #[DocParams('获取上传凭证')]
    protected function getToken()
    {
        $this->bucket = trim(Cache::get('qiniu.bucket.default'));

        if (!$this->bucket) {
            throw new CommonException('QiNiuDefaultBucketError');
        }

        //上传凭证有效时间
        $expires = 7200;
        //覆盖上传的文件
        //$keyToOverwrite = 'qiniu.mp4';
        $keyToOverwrite = null;
        //自定义返回值
        //$policy = null;
        $returnBody = '{"key":"$(key)","hash":"$(etag)","fsize":$(fsize),"name":"$(fname)"}';
        $policy = array(
            'returnBody' => $returnBody
        );

        $this->uploadToken = $this->auth->uploadToken($this->bucket, $keyToOverwrite, $expires, $policy, true);
    }

    #[DocParams('七牛云上传文件',['filePath'=>['type'=>'string','note'=>'文件路径'],'savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'array','note'=>'上传结果']])]
    public function uploadFile(string $filePath, string $savePath)
    {
        $result = QiNiuFacade::uploadFile(
            $filePath,
            $this->bucket,
            $savePath
        );

        return $result;
    }

    #[DocParams('获取私有空间的链接',['savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'string','note'=>'私有访问链接']])]
    public function getPrivateFileUrl(string $savePath)
    {
        $url = QiNiuFacade::getPrivateFileUrl($savePath);


        return $url;
    }

    #[DocParams('获取公有链接',['savePath'=>['type'=>'string','note'=>'保存路径'],'return'=>['type'=>'string','note'=>'公有访问链接']])]
    public function getPublicFileUrl(string $savePath)
    {
        $url = QiNiuFacade::getPublicFileUrl($savePath);

        return $url;
    }
}
