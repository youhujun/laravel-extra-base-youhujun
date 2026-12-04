<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-09-15 11:27:40
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:00:27
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Common/Phone.php
 */

namespace App\Rules\Common;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;

use App\Exceptions\Common\RuleException;

use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('自定义验证手机号')]
class Phone implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
	 #[DocParams('返回验证规则',['attribute'=>['type'=>'string','note'=>'字段名'],'value'=>['type'=>'string','note'=>'字段值'],'fail'=>['type'=>'\Illuminate\Translation\PotentiallyTranslatedString  $fail','note'=>'失败资源'],'return'=>['type'=>'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (isset($value) || !empty($value))
        {
            $phonePartten = '/^(13[0-9]|14[5|7]|15[0|1|2|3|4|5|6|7|8|9]|18[0|1|2|3|5|6|7|8|9])\d{8}$/';

            $phoneResult = preg_match($phonePartten, $value);

            if (!$phoneResult)
            {
                throw new RuleException(['code'=>10000,'msg'=>'手机号错误','error'=>'RulePhoneError'], $attribute);
            }
        }
    }
}
