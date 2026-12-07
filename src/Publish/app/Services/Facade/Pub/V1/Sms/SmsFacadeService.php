<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-06-28 18:18:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-07-15 15:26:31
 * @FilePath: \youhu-laravel-api-13\app\Services\Facade\Pub\V1\Sms\SmsFacadeService.php
 */

namespace App\Services\Facade\Pub\V1\Sms;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use App\Exceptions\Phone\CommonException;
use App\Facades\Pub\V1\Sms\TencentSmsFacade;

use app\DTOs\Pub\V1\Sms\Tencent\SendSmsDTO;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
/**
 * @see \App\Facades\Pub\V1\Sms\SmsFacade
 */
#[DocNote('短信门面服务')]
class SmsFacadeService
{
    #[DocParams('测试方法')]
    public function test()
    {
        echo "SmsFacadeService test";
    }

    #[DocNote('短信服务商列表')]
    protected $server = ['tencent','alibaba'];


    #[DocParams('发送验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'int', 'note' => '发送结果']])]
    public function sendVerifyCode(string $phone)
    {
        $defaultServer = Cache::get('sms');

        if (!$defaultServer) {
            throw new CommonException(['code' => 0,'msg' => '验证码初始化失败','error' => 'SmsInitError']);
        }

        $code = init_number_code();

        Redis::setex("sms:{$phone}", 60 * 30, $code);

        $sendResult = 0;

        //腾讯云发送短信验证码
        if ($defaultServer === $this->server[0]) {
            $templateId = trim(Cache::get("tencent.sms.templateId.userLogin"));

            if (!$templateId) {
                throw new CommonException(['code' => 0,'msg' => '腾讯云短信模版id获取失败','error' => 'TencentSmsTemplateIdError']);
            }

			$sendSmsDTO = new SendSmsDTO();
            //模版id
            // [tencent.sms.templateId.userRegist] => 1882890
            // [tencent.sms.templateId.userLogin] => 1882891
			$sendSmsDTO->templateId = $templateId;
            //短信内容
			$sendSmsDTO->smsContentArray[] = $code;
            //手机号
			$sendSmsDTO->phoneNumberArray[] = $phone;

            //p($smsParam);die;

            $sendResult = TencentSmsFacade::sendSms($sendSmsDTO);
        }

        //阿里云发送短信验证码
        if ($defaultServer === $this->server[1]) {
        }

        return $sendResult;
    }

    #[DocParams('发送注册验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'int', 'note' => '发送结果']])]
    public function sendUserRegisterCode(string $phone)
    {
        $defaultServer = Cache::get('sms');

        if (!$defaultServer) {
            throw new CommonException(['code' => 0,'msg' => '验证码初始化失败','error' => 'SmsInitError']);
        }

        $code = init_number_code();

        Redis::setex("sms-register:{$phone}", 60 * 30, $code);

        $sendResult = 0;

        //腾讯云发送短信验证码
        if ($defaultServer === $this->server[0]) {
            $templateId = trim(Cache::get("tencent.sms.templateId.userRegister"));

            if (!$templateId) {
                throw new CommonException(['code' => 0,'msg' => '腾讯云短信模版id获取失败','error' => 'TencentSmsTemplateIdError']);
            }

			$sendSmsDTO = new SendSmsDTO();

            //模版id
            // [tencent.sms.templateId.userRegist] => 1882890
            // [tencent.sms.templateId.userLogin] => 1882891
			$sendSmsDTO->templateId = $templateId;
            //短信内容
			$sendSmsDTO->smsContentArray[] = $code;
            //手机号
			$sendSmsDTO->phoneNumberArray[] = $phone;

            //p($smsParam);die;

            /**
             * @see  \App\Services\Facade\Pub\V1\Sms\TencentSmsFacadeService
             */
            $sendResult = TencentSmsFacade::sendSms($sendSmsDTO);
        }

        //阿里云发送短信验证码
        if ($defaultServer === $this->server[1]) {
        }

        return $sendResult;
    }

    #[DocParams('获取存储在redis的验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'string', 'note' => '验证码']])]
    public function getVerifyCode(string $phone)
    {
        $code = '';

        $isHasCOde = Redis::exists("sms:{$phone}");

        if ($isHasCOde) {
            $code =  Redis::get("sms:{$phone}");
        }

        return $code;
    }

    #[DocParams('获取用户注册码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'string', 'note' => '注册验证码']])]
    public function getUserRegisterCode(string $phone)
    {
        $code = '';

        $isHasCOde = Redis::exists("sms-register:{$phone}");

        if ($isHasCOde) {
            $code =  Redis::get("sms-register:{$phone}");
        }

        return $code;
    }
}
