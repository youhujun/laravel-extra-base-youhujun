<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-06-28 18:22:35
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-08 01:19:11
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Services/Facade/Pub/V1/Sms/TencentSmsFacadeService.php
 */

namespace App\Services\Facade\Pub\V1\Sms;

use Illuminate\Support\Facades\Cache;
use App\Exceptions\Common\CommonException;

use app\DTOs\Pub\V1\Sms\Tencent\SendSmsDTO;

use YouHuJun\Tool\App\Facades\V1\SMS\Tencent\TencentSMSFacade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Facades\Pub\V1\Sms\TencentSmsFacade
 */
#[DocNote('腾讯发送短信服务')]
class TencentSmsFacadeService
{
    #[DocParams('测试方法')]
    public function test()
    {
        echo "TencentSmsFacadeService test";
    }

	#[DocParams('腾讯云应用 id')]
    protected string $secretId;
	#[DocParams('腾讯云应用 key')]
    protected string $secretKey;

	#[DocParams('地域')]
    protected string $smsApConfig;

	#[DocParams('sdkAppId')]
    protected string $smsSdkAppId;

	#[DocParams('短信签名')]
    protected string $signName;

	#[DocParams('短信模版id')]
    protected string $templateId;

	#[DocParams('机号前缀')]
    protected string $phonePre;

	#[DocParams('curl请求 GET|POST')]
    protected string $curlMethods;

	#[DocParams('sing签名加密方式 TC3-HMAC-SHA256')]
    protected string $singMethods;



    #[DocParams('初始化腾讯云配置', ['return' => ['type' => 'void', 'note' => '初始化secretId/secretKey']])]
    public function init()
    {
        $this->secretId = trim(Cache::get('tencent.secretId'));

        if (!$this->secretId) {
            throw new CommonException(['code' => 0,'msg' => 'secretId不存在','error' => 'TencentSecretIdError']);
        }

        $this->secretKey = trim(Cache::get('tencent.secretKey'));

        if (!$this->secretKey) {
            throw new CommonException(['code' => 0,'msg' => 'secretKey不存在','error' => 'TencentSecretKeyError']);
        }
    }

    #[DocParams('发送短信验证码', ['sendSmsDTO' => ['type' => '\App\DTOs\Pub\V1\Sms\Tencent\SendSmsDTO', 'note' => '短信发送DTO'], 'return' => ['type' => 'bool', 'note' => '发送结果']])]
    public function sendSms(SendSmsDTO $sendSmsDTO):bool
    {
        //定义发送结果
        $sendResult = false;

        $this->init();

        //p($smsParam);die;

        if (!isset($sendSmsDTO->smsContentArray) || count($sendSmsDTO->smsContentArray) == 0) {
            throw new CommonException(['code' => 0,'msg' => '短信内容不存在','error' => 'TencentSmsContentError']);
        }

        if (!isset($sendSmsDTO->phoneNumberArray) || count($sendSmsDTO->phoneNumberArray) == 0) {
            throw new CommonException(['code' => 0,'msg' => '短信手机号不存在','error' => 'TencentSmsPhoneNumberError']);
        }

        if (isset($sendSmsDTO->smsApConfig)) {
            $smsApConfig = $sendSmsDTO->smsApConfig;
        }

        if (isset($sendSmsDTO->curlMethods)) {
            $curlMethods = $sendSmsDTO->curlMethods;
        }

        if (isset( $sendSmsDTO->signMethods)) {
            $signMethods = $sendSmsDTO->signMethods;
        }

        if (isset($sendSmsDTO->smsSdkAppId)) {
            $smsSdkAppId = $sendSmsDTO->smsSdkAppId;
        }

        if (isset($sendSmsDTO->signName)) {
            $signName =  $sendSmsDTO->signName;
        }

        if (isset($sendSmsDTO->phonePre)) {
            $phonePre = $sendSmsDTO->phonePre;
        }

        if (isset($sendSmsDTO->templateId)) {
            $templateId = $sendSmsDTO->templateId;
        }

        if (!isset($smsApConfig) || empty($smsApConfig)) {
            $smsApConfig = trim(Cache::get("tencent.sms.ap_config"));

            if (!$smsApConfig) {
                throw new CommonException(['code' => 0,'msg' => '地域不存在','error' => 'TencentSmsApConfigError']);
            }
        }

        if (!isset($smsSdkAppId) || empty($smsSdkAppId)) {
            $smsSdkAppId =  trim(Cache::get("tencent.sms.sdkAppId"));

            if (!$smsSdkAppId) {
                throw new CommonException(['code' => 0,'msg' => 'SdkAppId不存在','error' => 'TencentSmsSdkAppIdError']);
            }
        }

        if (!isset($signName) || empty($signName)) {
            $signName =  trim(Cache::get("tencent.sms.singName"));

            if (!$signName) {
                throw new CommonException(['code' => 0,'msg' => '签名不存在','error' => 'TencentSmsSignNameError']);
            }
        }

        if (!isset($templateId) || empty($templateId)) {
            $templateId = trim(Cache::get("tencent.sms.templateId.userLogin"));

            if (!$templateId) {
                throw new CommonException(['code' => 0,'msg' => '短信模版不存在','error' => 'TencentSmsTemplateIdError']);
            }
        }


        if (!isset($phonePre) || empty($phonePre)) {
            $phonePre = trim(Cache::get("tencent.sms.PhonePre"));

            if (!$phonePre) {
                throw new CommonException(['code' => 0,'msg' => '手机号前缀不存在','error' => 'TencentSmsPhonePreError']);
            }
        }

        if (!isset($curlMethods) || empty($curlMethods)) {
            $curlMethods = 'POST';
        }

        if (!isset($singMethods) || empty($singMethods)) {
            $singMethods = 'TC3-HMAC-SHA256';
        }

        $this->smsApConfig = $smsApConfig;
        $this->smsSdkAppId = $smsSdkAppId;
        $this->signName = $signName;
        $this->templateId = $templateId;
        $this->phonePre =  $phonePre;
        $this->curlMethods = $curlMethods;
        $this->singMethods = $singMethods;

		$phoneNumberArray = $sendSmsDTO->phoneNumberArray;



        foreach ($phoneNumberArray as &$value) {
            $value =  $this->phonePre.$value;
        }

        // 配置腾讯云参数
        $config = [
            'secretId' => $this->secretId,   // 替换为你的腾讯云SecretId
            'secretKey' => $this->secretKey, // 替换为你的腾讯云SecretKey
            'smsApConfig' => $this->smsApConfig,
            'smsSdkAppId' =>  $this->smsSdkAppId,
            'signName' => $this->signName,
            'templateId' => $this->templateId,
            'phonePre' =>  $this->phonePre,
        ];

        // 短信发送参数
        $smsParam = [
            'smsContent' => $sendSmsDTO->smsContentArray,              // 模板中的验证码
            'phoneNumber' => $phoneNumberArray,     // 发送的手机号
        ];


        /**
         * 腾讯云短信门面类
         *
         * @see \YouHuJun\Tool\App\Services\V1\SMS\Tencent\TencentSMSFacadeService
         */
        $sendResult = TencentSMSFacade::sendSms($config, $smsParam);

        return (bool)$sendResult;
    }
}
