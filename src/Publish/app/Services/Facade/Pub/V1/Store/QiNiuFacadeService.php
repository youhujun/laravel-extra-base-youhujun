<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-07-17 12:19:11
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 12:12:24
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
    public function test()
    {
        echo "QiNiuFacadeService test";
    }

    private string $accessKey;
    private string $secretKey;
    protected string $bucket;

    protected object $auth;
    protected string $uploadToken;
    protected string $cdnUrl;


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

    /**
     * 获取上传凭证
     */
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

    /**
     * 七牛云上传文件
     *
     * @param  [type] $filePath 文件路径
     * @param  [type] $savePath 保存路径
     */
    public function uploadFile(string $filePath, string $savePath)
    {
        $result = QiNiuFacade::uploadFile(
            $filePath,
            $this->bucket,
            $savePath
        );

        return $result;
    }

    /**
     * 获取私有空间的链接
     * @param  [type] $savePath
     */
    public function getPrivateFileUrl(string $savePath)
    {
        $url = QiNiuFacade::getPrivateFileUrl($savePath);


        return $url;
    }

    /**
     * 获取公有链接
     */
    public function getPublicFileUrl($savePath)
    {
        $url = QiNiuFacade::getPublicFileUrl($savePath);

        return $url;
    }
}
