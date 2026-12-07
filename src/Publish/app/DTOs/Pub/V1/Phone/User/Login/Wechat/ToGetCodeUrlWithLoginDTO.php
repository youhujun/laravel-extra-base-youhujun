<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-04-26 17:05:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 12:21:05
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/DTOs/Pub/V1/Phone/User/Login/Wechat/ToGetCodeUrlWithLoginDTO.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */
namespace App\DTOs\Pub\V1\Phone\User\Login\Wechat;

use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\DTOs\Traits\BaseDTOTrait;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\Common\RuleException;
use App\Rules\Pub\Required;
use App\Rules\Pub\Numeric;
use App\Rules\Pub\CheckString;

#[DocNote('DTO')]
class ToGetCodeUrlWithLoginDTO
{
    use BaseDTOTrait;

    #[DocParams('授权scope类型',['required'=>1,'type'=>'number'])]
    public int $scope_type = 0;
    #[DocParams('防伪状态标识',['required'=>1,'type'=>'number'])]
    public int $state = 0;
    #[DocParams('授权回调地址',['required'=>1,'type'=>'string'])]
    public string $auth_redirect_url = '';

    #[DocParams('字段映射,核心约定必须实现')]
    public function getFieldMap(): array
    {
        return ['scope_type', 'state', 'auth_redirect_url'];
    }

    #[DocParams('校验规则')]
    public function rules(): array
    {
        return [
            'scope_type' => ['bail', new Required(), new Numeric()],
            'state' => ['bail', new Required(), new Numeric()],
            'auth_redirect_url' => ['bail', new Required(), new CheckString()],
        ];
    }

    #[DocParams('必填校验字段')]
    protected function requiredFields(): array
    {
        return ['scope_type', 'state', 'auth_redirect_url'];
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
        $this->auth_redirect_url = f($this->auth_redirect_url);
        return $this;
    }
}
