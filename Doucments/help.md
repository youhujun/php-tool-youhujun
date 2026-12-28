
# php-tool-youhujun 助手函数文档

> 位于组件包 `src\config\` 目录，compsoer配置files自动加载。


## 内置助手函数

### curl_helper.php

>/src/config/curl_helper.php

| 函数名称 | 参数说明 | 返回值说明 | 函数作用说明 |
| ---- | ---- | ---- | ---- |
| `http_get($url, $headers = [])` | `$url`: 请求地址<br>`$headers`: 请求头数组 | 响应字符串/失败false | CURL 发送 GET 请求 |
| `http_post($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 POST 请求 |
| `http_put($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 PUT 请求 |
| `http_delete($url, $headers = [], $data = null)` | `$url`: 请求地址<br>`$headers`: 请求头<br>`$data`: 提交数据 | 响应字符串/失败false | CURL 发送 DELETE 请求 |
| `http_head($url, $headers = [])` | `$url`: 请求地址<br>`$headers`: 请求头 | 响应头字符串 | CURL 发送 HEAD 请求 |

### tool_helper.php

>/src/config/tool_helper.php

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
| `check_number(mixed $id)` | `$id`: 待验证ID | 有效ID/0 | 验证是否为纯数字（有效转整型返回，无效返回0） |
