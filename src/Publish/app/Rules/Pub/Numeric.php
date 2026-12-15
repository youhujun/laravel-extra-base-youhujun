<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-08-09 13:44:50
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:19:58
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/Numeric.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查数值格式规则')]
class Numeric implements ValidationRule
{
	#[DocParams('验证是否为数值格式', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = false;

        if(isset($value) || !empty($value))
        {
            $checkIsArray = is_array($value);

            if(!$checkIsArray)
            {
                $numericPartten = '/^(-1|[\d.]+)$/';

                $numericResult = preg_match($numericPartten, $value);

                if($numericResult)
                {
                    $result = true;
                }
            }
        }

        if(!$result)
        {
            throw new RuleException([ 'code'=>10000, 'msg'=>'必须是数字类型','error'=>'RuleNumericError' ],$attribute);
        }
    }
}
