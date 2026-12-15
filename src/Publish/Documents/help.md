## 助手函数

### 助手函数说明:

助手函数分为三部分,一部分伴随组件包发布安装位于config\help.php中,这里面的助手函数紧密依赖业务,可以理解为是跟随业务需要拓展的.可以自行查看,并且拓展维护,
另一部分是组件包内置的,组件包也可分为两部分,一个部分是不依赖于laravel框架的通用助手函数,位于php-tool-youhujun组件包中,这里面都是通用的函数,可以直接使用,
另一个部分是依赖于laravel框架的助手函数,位于laravel-fast-api-youhujun组件包中(src\config\目录下)

---

## php-tool-youhujun工具包

### curl_helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `http_get($url, $headers = [])` | `$url`: 请求地址<br>`$headers`: 请求头数组 | 响应字符串/失败false | CURL 发送 GET 请求 |
| `http_post($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 POST 请求 |
| `http_put($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 PUT 请求 |
| `http_delete($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 DELETE 请求 |
| `http_head($url, $headers = [])` | `$url`: 请求地址<br>`$headers`: 请求头 | 响应头字符串 | CURL 发送 HEAD 请求 |

### tool_helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `p(mixed $param)` | `$param`: 任意类型数据 | 无返回值 | 格式化打印数据调试 |
| `f(mixed $param, int $type = 0)` | `$param`: 字符串/数组<br>`$type`: 0转义/1去标签 | 过滤后内容 | 过滤HTML标签/转义实体（数组递归处理） |
| `code(?array $code = null, ?array $add = null)` | `$code`: 返回码数组<br>`$add`: 附加数据 | 合并后数组 | 接口返回数据合并 |
| `init_number_code()` | 无参数 | 4位数字字符串 | 生成短信验证码 |
| `mask_string(string $dataString, int $prefixLen = 3, int $suffixLen = 4)` | `$dataString`: 待处理字符串<br>`$prefixLen`: 前缀保留长度<br>`$suffixLen`: 后缀保留长度 | 脱敏后字符串 | UTF-8按字符脱敏（中间以*填充） |
| `get_now_date_time()` | 无参数 | 时间字符串 | 获取当前时间（Y-m-d H:i:s） |
| `get_show_amount(int $amount)` | `$amount`: 金额（分） | 金额字符串 | 分转元显示金额（bcdiv保留2位） |
| `get_cascader_array(array $cascader_id_array = [])` | `$cascader_id_array`: 级联数组 | 一维ID数组 | 级联数组转一维去重数组（兼容一维） |
| `is_serialized(mixed $data)` | `$data`: 待检测数据 | true/false | 判断是否为PHP序列化数据 |
| `array_level(array $arr)` | `$arr`: 数组 | 维度数字 | 计算数组最大维度 |
| `total(mixed $arr, array &$levels, int $level = 0)` | `$arr`: 数据<br>`$levels`: 层级数组（引用）<br>`$level`: 当前层级 | 无返回值 | 递归计算数组维度（辅助） |
| `to_array(mixed $array)` | `$array`: 数组 | 处理后数组 | 数组元素转为单元素数组（非数组返回空数组） |
| `check_id(mixed $id)` | `$id`: 待验证ID | 有效ID/0 | 验证ID是否为纯数字（有效转整型返回，无效返回0） |

---

## laravel-extra-base-youhujun组件包内置助手函数

> 位于组件包 `src\config\` 目录，随 ServiceProvider 自动加载。


### helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `plog(mixed $data, string $typeDir = 'common', string $logFileName = 'common')` | `$data`: 日志数据<br>`$typeDir`: 日志分类目录<br>`$logFileName`: 日志文件名（不含扩展名） | 写入字节数/false | 自定义日志写入文件（storage/logs/custom/{typeDir}/Y-m-d/，JSON格式，目录竞态安全） |
| `convert_to_string(mixed $data)` | `$data`: 数组/模型/对象 | 字符串 | 数据转字符串（Model/Collection序列化，数组/对象JSON，标量原样返回） |
| `append_config_item(string $configFile, string $item)` | `$configFile`: 目标文件绝对路径，如 config_path('help.php')<br>`$item`: 待插入的完整一行（含结尾逗号），形如 'key'=>env('KEY', default) | true/false | 向 PHP 配置文件（return [...] 数组）末尾幂等追加一项配置，已存在则跳过 |
| `append_env_item(string $detectKey, string $content, string $envFile = '')` | `$detectKey`: 幂等检测的 key（可带可不带 =），如 APP_VERSION<br>`$content`: 要追加的内容（可多行、可含注释）<br>`$envFile`: env 文件路径，默认 base_path('.env') | true/false | 向 .env 文件幂等追加配置项，已存在则跳过 |
| `em(\Throwable $e, $log = false, $notification = false)` | `$e`: 异常对象<br>`$log`: 是否记录日志<br>`$notification`: 是否发送通知 | 异常信息字符串 | 统一异常处理、日志、通知 |

### container_helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `resolve_with_validation(Application $app, ?string $concrete, string $interface, ?string $default = null)` | `$app`: Laravel 应用实例<br>`$concrete`: 要解析的类<br>`$interface`: 必须实现的接口<br>`$default`: 默认类（可选） | 解析后的实例对象 | 从容器解析类并验证接口实现 |

