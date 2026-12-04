<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-08-10 14:16:39
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:16:59
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/ChineseCodeNumberLine.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查中文/字母/数字/下划线/横线规则')]
class ChineseCodeNumberLine implements ValidationRule
{
	#[DocParams('验证中文/字母/数字/下划线/横线格式', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( isset($value) || !empty($value))
        {
            $chineseCodeNumberLinePartten = '/^([\x{4e00}-\x{9fa5}]|[a-zA-Z0-9_-])+$/u';

            $chineseCodeNumberLineResult = preg_match($chineseCodeNumberLinePartten, $value);

            if(!$chineseCodeNumberLineResult)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'必须由中文字符字母数字下划线组成','error'=>'RuleChineseCodeNumberLineError' ],$attribute);
            }
        }
    }
}
