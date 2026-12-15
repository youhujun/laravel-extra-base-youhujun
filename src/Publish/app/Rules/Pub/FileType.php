<?php
/*
 * @Descripttion:
 * @version: v1
 * @Author: lak 15931400746@163.com
 * @Date: 2023-08-11 17:22:17
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:17:46
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/FileType.php
 */

namespace App\Rules\Pub;

use Closure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;

#[DocNote('检查文件类型规则')]
class FileType implements ValidationRule
{
	#[DocParams('验证是否为小写字母格式', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( isset($value) || !empty($value))
        {
            $fileTypePartten = '/^[a-z]+$/';

            $fileTypeResult = preg_match($fileTypePartten, $value);

            if(!$fileTypeResult)
            {
                throw new RuleException([ 'code'=>10000, 'msg'=>'文件类型填写不正确,必须由一个或多个小写字母组成','error'=>'RuleFileTypeError' ],$attribute);
            }
        }
    }
}
