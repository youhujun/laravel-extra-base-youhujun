<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: lak 15931400746@163.com
 * @Date: 2023-08-14 17:57:17
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:19:13
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/LetterNumberUnderLine.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查字母/数字/下划线规则')]
class LetterNumberUnderLine implements ValidationRule
{
	#[DocParams('验证字母/数字/下划线格式', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (isset($value) || !empty($value))
        {
            $CheckLetterNumberUnderLine = '/^|[a-zA-Z0-9_]+$/u';

            $CheckLetterNumberUnderLineVerify = preg_match($CheckLetterNumberUnderLine, $value);

            if (!$CheckLetterNumberUnderLineVerify)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'必须由中文字符字母数字下划线组成','error'=>'RuleLetterNumberUnderLineError' ], $attribute);
            }
        }
    }
}
