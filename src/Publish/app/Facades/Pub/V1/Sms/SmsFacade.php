<?php
/*
 * @Descripttion: 短信门面代理
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-06-28 18:18:00
 * @LastEditors: youhujun 2900976495@qq.com & xueer
 * @LastEditTime: 2026-07-15 00:00:00
 * @FilePath: \App\Facades\Pub\V1\Sms\SmsFacade.php
 */

namespace App\Facades\Pub\V1\Sms;

use Illuminate\Support\Facades\Facade;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

/**
 * @see \App\Services\Facade\Pub\V1\Sms\SmsFacadeService
 */
#[DocNote('短信门面代理')]
class SmsFacade extends Facade
{
    #[DocParams('静态代理方法', ['return' => ['type' => 'string', 'note' => '绑定门面服务的类名']])]
    protected static function getFacadeAccessor()
    {
        return "SmsFacade";
    }

    #[DocParams('发送验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'int', 'note' => '发送结果']])]
    public static function sendVerifyCode(string $phone)
    {
        return static::getFacadeRoot()->sendVerifyCode($phone);
    }

    #[DocParams('发送注册验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'int', 'note' => '发送结果']])]
    public static function sendUserRegisterCode(string $phone)
    {
        return static::getFacadeRoot()->sendUserRegisterCode($phone);
    }

    #[DocParams('获取存储在redis的验证码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'string', 'note' => '验证码']])]
    public static function getVerifyCode(string $phone)
    {
        return static::getFacadeRoot()->getVerifyCode($phone);
    }

    #[DocParams('获取用户注册码', ['phone' => ['type' => 'string', 'note' => '手机号'], 'return' => ['type' => 'string', 'note' => '注册验证码']])]
    public static function getUserRegisterCode(string $phone)
    {
        return static::getFacadeRoot()->getUserRegisterCode($phone);
    }
}
