<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-04-26 17:05:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-04-26 17:06:59
 * @FilePath: \youhu-laravel-api-12\app\DTOs\LaravelFastApi\V1\Phone\User\Login\Wechat\AuthToLoginByCodeDTO.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */
namespace App\DTOs\Pub\V1\Phone\User\Login\Wechat;

use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\DTOs\Traits\BaseDTOTrait;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\Common\RuleException;
use App\Rules\Pub\Required;
use App\Rules\Pub\CheckString;

#[DocNote('DTO')]
class GetOpenIdByCodeWithMiniProgramDTO
{
    use BaseDTOTrait;

    #[DocParams('小程序appid',['required'=>1,'type'=>'string'])]
    public string $appid = '';
    #[DocParams('授权code',['required'=>1,'type'=>'string'])]
    public string $code = '';

    #[DocParams('字段映射,核心约定必须实现')]
    public function getFieldMap(): array
    {
        return ['appid', 'code'];
    }

    #[DocParams('校验规则')]
    public function rules(): array
    {
        return [
            'appid' => ['bail', new Required(), new CheckString()],
            'code' => ['bail', new Required(), new CheckString()],
        ];
    }

    #[DocParams('必填校验字段')]
    protected function requiredFields(): array
    {
        return ['appid', 'code'];
    }

    #[DocParams('验证字段')]
    public function validate(array $data): self
    {
        $validator = Validator::make($data, $this->rules(), []);
        $validated = $validator->validated();

        foreach ($this->requiredFields() as $field) {
            if (!isset($validated[$field])) {
                throw new RuleException('RuleRequiredError', $field);
            }
        }

        $this->fill($validated);
        $this->formatFields();

        return $this;
    }

    #[DocParams('格式化|过滤|处理字段')]
    public function formatFields(): self
    {
        $this->appid = f($this->appid);
        $this->code = f($this->code);
        return $this;
    }
}
