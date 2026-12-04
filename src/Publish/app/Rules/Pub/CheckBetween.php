<?php
/*
 * @Descripttion:
 * @version:
 * @Author: Lak
 * @Date: 2023-08-10 10:13:57
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:05:02
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查长度范围规则')]
class CheckBetween implements ValidationRule
{
    #[DocNote('最小值')]
    protected int $minLength = 0;

    #[DocNote('最大值')]
    protected int  $maxLength;

    public function __construct(int $minLength,int $maxLength)
    {
        $this->minLength = $minLength;

        $this->maxLength = $maxLength;
    }

	#[DocParams('验证是否符合长度范围', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( isset($value) || !empty($value))
        {
            $checkBetweenResult = mb_strlen($value);

            if ($checkBetweenResult < $this->minLength || $checkBetweenResult > $this->maxLength)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'长度不符合','error'=>'RuleCheckBetweenLengthError'],$attribute);
            }
        }
    }
}
