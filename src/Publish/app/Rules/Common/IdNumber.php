<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2023-09-08 17:22:16
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:00:34
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Common/IdNumber.php
 */

namespace App\Rules\Common;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;

use App\Exceptions\Common\RuleException;

use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('自定义验证身份证号')]
class IdNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
	 #[DocParams('返回验证规则',['attribute'=>['type'=>'string','note'=>'字段名'],'value'=>['type'=>'string','note'=>'字段值'],'fail'=>['type'=>'\Illuminate\Translation\PotentiallyTranslatedString  $fail','note'=>'失败资源'],'return'=>['type'=>'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if(isset($value) && !empty($value))
        {
            $idNumberPartten = "/(^\d{15}$)|(^\d{18}$)|(^\d{17}(\d|X|x)$)/";

            $idNumberResult = preg_match($idNumberPartten, $value);

            if(!$idNumberResult)
            {
                throw new RuleException(['code'=>10000,'msg'=>'身份证号格式错误','error'=>'RuleIdNumberError'],$attribute);
            }
        }
    }
}
