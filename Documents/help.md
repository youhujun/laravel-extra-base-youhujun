
# laravel-extra-base-youhujun组件包助手函数

## 内置助手函数

> 位于组件包 `src\config\` 目录，compsoer配置files自动加载。

### helper.php

>/src/config/helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `plog(mixed $data, string $typeDir = 'common', string $logFileName = 'common')` | `$data`: 日志数据<br>`$typeDir`: 日志分类目录<br>`$logFileName`: 日志文件名（不含扩展名） | 写入字节数/false | 自定义日志写入文件（storage/logs/custom/{typeDir}/Y-m-d/，JSON格式，目录竞态安全） |
| `convert_to_string(mixed $data)` | `$data`: 数组/模型/对象 | 字符串 | 数据转字符串（Model/Collection序列化，数组/对象JSON，标量原样返回） |
| `append_config_item(string $configFile, string $item)` | `$configFile`: 目标文件绝对路径，如 config_path('help.php')<br>`$item`: 待插入的完整一行（含结尾逗号），形如 'key'=>env('KEY', default) | true/false | 向 PHP 配置文件（return [...] 数组）末尾幂等追加一项配置，已存在则跳过 |
| `append_env_item(string $detectKey, string $content, string $envFile = '')` | `$detectKey`: 幂等检测的 key（可带可不带 =），如 APP_VERSION<br>`$content`: 要追加的内容（可多行、可含注释）<br>`$envFile`: env 文件路径，默认 base_path('.env') | true/false | 向 .env 文件幂等追加配置项，已存在则跳过 |

### container_helper.php

>/src/config/helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `resolve_with_validation(Application $app, ?string $concrete, string $interface, ?string $default = null)` | `$app`: Laravel 应用实例<br>`$concrete`: 要解析的类<br>`$interface`: 必须实现的接口<br>`$default`: 默认类（可选） | 解析后的实例对象 | 从容器解析类并验证接口实现,主要是为了配合Contract实现组件包业务可插拔 |

## 发布到项目中助手函数

> 发布后位于项目/config/custom/laravel-extra-base/help_func.php,通过LaravelExtraBaseServiceProvider.php加载生效

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `make_hash_pass(string $originString)` | `$originString`: 原始字符串 | 哈希字符串 | 加盐SHA256哈希加密（盐值取config common.hash.salt） |
| `get_mask_by_cipher(string $cipher, int $start = 1, int $end = 0)` | `$cipher`: AES密文<br>`$start`: 脱敏开始位置（默认1）<br>`$end`: 脱敏结束位置（默认0） | mask掩码字符串 | 根据加密密文获取掩码（AES解密后做字符串脱敏，原文长度<3时末位不掩码） |
| `get_single_cascader_id_array(Collection $mapCollection, object $dataObject)` | `$mapCollection`: 根据id映射的数据集合<br>`$dataObject`: 数据对象 | array 单个级联id数组 | 获取单个级联需要的 id 数组（递归向上取父级，配合级联使用） |
| `get_all_children_collection(Collection $parentMapCollection, object $dataObject)` | `$parentMapCollection`: 父级映射集合<br>`$dataObject`: 数据对象 | Collection 所有子级集合 | 获取所有子级集合（递归向下取全部子孙，配合级联使用） |