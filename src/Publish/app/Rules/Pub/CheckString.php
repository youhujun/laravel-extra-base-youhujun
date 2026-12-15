<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: lak 15931400746@163.com
 * @Date: 2023-08-14 18:02:09
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:13:06
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/CheckString.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查是否为字符串规则')]
class CheckString implements ValidationRule
{
	#[DocParams('验证是否为字符串', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( isset($value) || !empty($value))
        {
            $checkStringResult = is_string($value);

            if(!$checkStringResult)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'必须是字符串','error'=>'RuleCheckStringError' ],$attribute);
            }
        }
    }
}
