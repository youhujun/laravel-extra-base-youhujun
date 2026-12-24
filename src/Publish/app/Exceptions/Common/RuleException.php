<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-08-09 14:15:32
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 23:00:54
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Exceptions/Common/RuleException.php
 */

namespace App\Exceptions\Common;

use Exception;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('自定义验证规则异常')]
class RuleException extends Exception
{
    #[DocParams('验证规则的属性值')]
    public string $attribute;

    #[DocParams('错误码或者错误数组')]
    public mixed $errorKey;

    #[DocParams('日志存储消息')]
    public string $errorMsg;

    #[DocParams('直接返回容器')]
    public array $responseArray = [];


    #[DocParams('Class constructor.', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'attribute' => ['type' => 'mixed', 'note' => '验证规则的属性值'], 'return' => ['type' => 'void']])]
    function __construct(mixed $errorKey = null, $attribute = null)
    {
        if ($attribute) {
            $this->attribute = $attribute;
        }

        if ($errorKey) {
            if (is_string($errorKey)) {
                $this->errorKey = $errorKey;
                $this->errorMsg = config("rule_code.{$this->errorKey}.msg") . "--{$this->attribute}";
            }

            if (is_array($errorKey)) {
                $this->responseArray = array_merge($errorKey, ['attribute' => $this->attribute]);
            }
        } else {
            $this->errorKey = 'serverError';
            $this->errorMsg = "服务器异常";
        }
    }

    #[DocParams('发送报告', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'return' => ['type' => 'void']])]
    public function report()
    {
        if (config('common.is_send_exception_notice')) {
            em($this, true, true);
        }

        em($this, true);
    }

    #[DocParams('渲染返回', ['errorKey' => ['type' => 'mixed', 'note' => '错误码或者错误数组'], 'return' => ['type' => 'void']])]
    public function render()
    {
        if (count($this->responseArray)) {

            return $this->responseArray;
        }

        return code(config("rule_code.{$this->errorKey}"), ['attribute' => $this->attribute]);
    }
}
