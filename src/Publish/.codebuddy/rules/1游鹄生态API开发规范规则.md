---
description: 1游鹄生态API开发规范规则
alwaysApply: true
enabled: true
updatedAt: 2026-11-30T18:45:04.416Z
provider: youhujun
---

# API开发规范

## 命名规范

### 全局命名规范
PascalCase（大驼峰）：类名、控制器名、模型名、DTO 名，首字母全大写
camelCase（小驼峰）：变量、方法、普通属性，一眼就知道是内存里的业务对象
snake_case（下划线）：数据库字段、表名、ES 字段，和数据源强绑定
UPPER_SNAKE_CASE（全大写下划线）：常量、配置项

### 1. 命名规范

#### 1.1 变量命名

- 模型对象命名：首字母小写最后跟随Object后缀,例如 `$userObject`,`$userInfoObject`
- 集合命名: 首字母小写最后跟随Collection后缀,例如 `$userCollection`,`$userInfoCollection`
- 枚举命名: 首字母小写最后跟随Enum后缀,例如 `$userEnum`,`$userInfoEnum`
- 常量命名: 全部大写,单词间用下划线分隔,例如 `USER_INFO_COLLECTION`,`USER_INFO_ENUM`
- 函数命名: 首字母小写后面大写,例如 `getUserInfo`,`getAdminRole`
- 类命名: 首字母大写,单词间用大写字母分隔,例如 `UserInfo`,`UserInfoCollection`
- 接口命名: 首字母大写,单词间用大写字母分隔,例如 `IUserInfo`,`IUserInfoCollection`
- 配置文件命名: 全部小写,单词间用下划线分隔,例如 `user_info.php`,`user_info_collection.php`
- 数据库字段命名: 全部小写,单词间用下划线分隔,例如 `user_uid`,`user_info_id`,所有涉及分库分表模型的主键必须是 `xxx_uid` 格式（如 `user_uid`, `user_info_uid`），禁止写成 `xxx_ud`。

#### 1.2 函数命名

- 全局函数: 首字母小写,单词间用下划线分隔,例如 `get_user_info`,`get_admin_role`采用snake_case命名
- 类方法: 首字母小写,单词间用驼峰命名,例如 `getUserInfo`,`getAdminRole`采用camelCase命名
  
## 分库分表开发规范

1.  操作分片表前，必须调用 `bindShardBusinessId($businessId)` 方法绑定分片。

