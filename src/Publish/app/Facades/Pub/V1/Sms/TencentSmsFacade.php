<?php
/*
 * @Descripttion: 腾讯短信门面代理
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-06-28 18:22:35
 * @LastEditors: youhujun 2900976495@qq.com & xueer
 * @LastEditTime: 2026-07-15 00:00:00
 * @FilePath: \App\Facades\Pub\V1\Sms\TencentSmsFacade.php
 */

namespace App\Facades\Pub\V1\Sms;

use Illuminate\Support\Facades\Facade;

//DTO
use App\DTOs\Pub\V1\Sms\Tencent\SendSmsDTO;


//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Sms\TencentSmsFacadeService
 */
#[DocNote('腾讯短信门面代理')]
class TencentSmsFacade extends Facade
{
    #[DocParams('静态代理方法', ['return' => ['type' => 'string', 'note' => '绑定门面服务的类名']])]
    protected static function getFacadeAccessor()
    {
        return "TencentSmsFacade";
    }

    #[DocParams('发送短信验证码', ['sendSmsDTO' => ['type' => '\\App\\DTOs\\Pub\\V1\\Sms\\Tencent\\SendSmsDTO', 'note' => '短信发送DTO'], 'return' => ['type' => 'bool', 'note' => '发送结果']])]
    public static function sendSms(SendSmsDTO $sendSmsDTO): bool
    {
        return static::getFacadeRoot()->sendSms($sendSmsDTO);
    }
}
