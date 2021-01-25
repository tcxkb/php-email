# SMTP邮件发送

#### 安装教程

```bash
composer require dgwht/email
```



#### 使用说明

>邮件发送

```php
use dgwht/email/Email;

$EMAIL = new Email([
    "host" => "smtp.exmail.qq.com",
    "port" => "25",
    "user" => "admin@dgwht.com",
    "pass" => "xxxxxxxxx",
    "email" => "admin@dgwht.com",
]);
$ret = $EMAIL->send('2393176043@qq.com','标题测试','内容测试');

if($ret){
    echo "成功：[{$EMAIL->Msg}]";
}else{
    echo "失败：[{$EMAIL->Msg}]";
}
```

