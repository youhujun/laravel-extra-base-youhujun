# laravel-extra-base-youhujun

| 项目名称                  | 托管平台 | 项目地址                                                                                                         |
| ------------------------- | -------- | ---------------------------------------------------------------------------------------------------------------- |
| laravel-extra-base-youhujun | GitCode  | [https://gitcode.com/youhujun/laravel-extra-base-youhujun](https://gitcode.com/youhujun/laravel-fast-api-youhujun) |
| laravel-extra-base-youhujun | Gitee    | [https://gitee.com/youhujun/laravel-extra-base-youhujun](https://gitee.com/youhujun/laravel-extra-base-youhujun)     |
| laravel-extra-base-youhujun | GitHub   | [https://github.com/youhujun/laravel-extra-base-youhujun](https://github.com/youhujun/llaravel-extra-base-youhujun)   |

## 项目简介

**laravel-extra-base-youhujun是laravel基础能力拓展组件包,主要包含自定义命令,助手函数和拓展的自定义配置文件该组件包脱胎于laravel-fast-api-youhujun.** 
这样做有以下两个好处:
1解决与laravel-fast-api-youhujun组件包辑耦合,不用强行绑定laravel-fast-api-youhujun的业务逻辑
2对于已经在运行的laravel项目,或者特殊新项目可以平滑安装适配


## 项目特点

### 1\. 自研 DocNote / DocParams 注解规范

基于 PHP 原生 Attribute 打造自研注解体系，类、方法、字段全维度标准化文档化，注解可被反射解析。**注解即文档、文档即真相**，告别注释与代码两张皮，接口文档、参数说明、类型定义有了统一权威来源。

![示例1](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/doc_01.png)
![示例2](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/doc_02.png)

### 2\. 脚手架命令双端增强，进入高效开发时代

后端自定义命令 \+ 前端脚手架命令双重增强，一键生成前后端**强类型、高标准模板代码**；前端可根据后端注解**自动生成 TypeScript 类型定义，并支持自动校正**——后端一改，前端即知，前后端类型一体化，真正进入高效开发时代。

![示例1](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/ml_01.png)
![示例2](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/ml_02.png)
![示例3](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/ml_03.png)
![示例4](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/ml_04.png)
![示例5](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/ml_05.png)



### 3\. 全链路强类型完善与规范

不止于 DTO——从 Controller 入参、DTO 校验、Facade/Service 业务层，到 Event/Listener/Job 异步链路、Model 数据层，**全链路强类型规范落地**。类型即约束、约束即质量，从根源上杜绝参数错乱、隐式传参等高频隐患。

![示例](https://visit.youhujun.com/qiniu.youhujun.com/laravel-fast-api-3.0/strong_01.png)



### 4\. 助手函数全面优化增强

助手函数全量整理、优化、增强，统一注解化、文档化，通用函数与业务函数分层清晰，开箱即用，检索有据。


## 项目文档

详细开发手册、部署教程、架构解析、常见问题，统一查阅官方文档：[点击此处查看完整文档](https://www.youhu.club/)


## 安装

```bash
composer require youhujun/laravel-extra-base-youhujun
```

### 环境要求

- PHP >= 8.3
- 扩展: imagick,swoole,redis,memcached,mb-string,path-info
- redis,elsticsearch,mysql

全部环境配置、环境搭建教程，可查阅官方博客详细文档。


**游鹄生态 — 理想乡的拓荒者，深耕企业级开源架构**