<?php

/*
 * @Descripttion:
 * @version:
 * @Author: Lak
 * @Date: 2023-08-09 16:31:57
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:00:14
 */

namespace App\Rules\Pub;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查是否为数组规则')]
class CheckArray implements ValidationRule
{
	#[DocParams('验证是否为数组', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (isset($value) || !empty($value)) {
            $checkArrayResult = is_array($value);

            if (!$checkArrayResult) {
                throw new RuleException([ 'code'=>10000, 'msg'=>'必须是数组','errror'=>'RuleCheckArrayError'], $attribute);
            }
        }
    }
}
