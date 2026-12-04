<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-08-12 18:01:37
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:18:39
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/FormatTime.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查时间格式规则')]
class FormatTime implements ValidationRule
{
    #[DocNote('时间类型,10=Y-m-d,20=Y-m-d H:i:s')]
    protected int $timeType;

    public function __construct($timeType = 10)
    {
        $this->timeType = $timeType;
    }

	#[DocParams('验证时间格式', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if(isset($value))
        {
			$timePartten = '';
			
            if($this->timeType == 10)
            {
                $timePartten = '/^\d{4}-\d{2}-\d{2}$/';
            }

            if($this->timeType == 20)
            {
                $timePartten =  '/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2}$/';
            }

            $timeResult = preg_match($timePartten, $value);

            if(!$timeResult)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'时间格式不正确','error'=>'RuleFormatTimeError' ],$attribute);
            }
        }
    }
}
