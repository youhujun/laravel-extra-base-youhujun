<?php

/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2022-03-26 11:01:07
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 23:08:49
 */

namespace App\Exceptions\Api;

use Exception;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('微服务API通信异常')]
class CommonException extends Exception
{
    #[DocParams('错误码或者错误数组')]
    public mixed $errorKey;

    #[DocParams('日志存储消息')]
    public string $message;

    #[DocParams('发送邮件通知的错误码  可以在这里定义')]
    public array $emailArray;

    #[DocParams('直接返回容器')]
	public array $responseArray = [];


    #[DocParams('Class constructor.', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'return' => ['type' => 'void']])]
    public function __construct($errorKey = null)
    {
        if ($errorKey) {

            if(is_string($errorKey)){
                $this->errorKey = $errorKey;

                $message = config("api_code.{$this->errorKey}.msg");

                if (!$message) {
                    $message = config("common_code.{$this->errorKey}.message");
                }

                if (!$message) {
                    $this->errorKey = 'CodeError';
                    $this->message = "错误码不存";
                }

            }

        } else {
            $this->errorKey = 'ServerError';
            $this->message = "服务器异常";
        }

        $this->emailArray = config('api_code.EmailArray');
    }

    #[DocParams('发送报告', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'return' => ['type' => 'void']])]
    public function report()
    {
        if (count($this->emailArray) && \in_array($this->errorKey, $this->emailArray)) {
            em($this, true, true);
        } else {
            em($this, true);
        }
    }

    #[DocParams('渲染返回', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'return' => ['type' => 'void']])]
    public function render()
    {
        if(count($this->responseArray)){

			return $this->responseArray;
		}
        return code(config("api_code.{$this->errorKey}"));
    }
}
