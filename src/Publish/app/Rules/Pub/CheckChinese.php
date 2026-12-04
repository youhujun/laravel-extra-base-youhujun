<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-08-10 13:57:22
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:06:22
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/CheckChinese.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查中文字符规则')]
class CheckChinese implements ValidationRule
{
	#[DocParams('验证是否为中文', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( isset($value) || !empty($value))
        {
            $chinesePartten = '/^[\x{4e00}-\x{9fa5}]+$/u';

            $chineseResult = preg_match($chinesePartten, $value);

            if(!$chineseResult)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'必须由一个或多个汉字组成','error'=>'RuleChineseError'],$attribute);
            }
        }
    }
}
