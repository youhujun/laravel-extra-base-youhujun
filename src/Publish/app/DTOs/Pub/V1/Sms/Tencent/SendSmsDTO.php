<?php
/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-07-15 15:03:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-07-15 15:22:28
 * @FilePath: \youhu-laravel-api-13\app\DTOs\Pub\V1\Sms\Tencent\SendSmsDTO.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace App\DTOs\Pub\V1\Sms\Tencent;

use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
/**
 * @see 控制器路径
 */
#[DocNote('腾讯发送短信DTO')]
class SendSmsDTO
{
	#[DocParams('短信内容数组(例如:[0568])')]
    public Array $smsContentArray = [];

	#[DocParams('手机号数组(例如[****])')]
    public array $phoneNumberArray = [];

    #[DocParams('短信模版id')]
    public string $templateId = '';

	#[DocParams('地域')]
    public ?string $smsApConfig = '';

	#[DocParams('sdkAppId')]
    public ?string $smsSdkAppId = '';

	#[DocParams('短信签名')]
    public ?string $signName = '';

	#[DocParams('机号前缀')]
    public ?string $phonePre;

	#[DocParams('curl请求 GET|POST')]
    public ?string $curlMethods;

	#[DocParams('sing签名加密方式 TC3-HMAC-SHA256')]
    public ?string $signMethods;


}
