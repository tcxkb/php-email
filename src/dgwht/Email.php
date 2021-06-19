<?php
namespace dgwht;

use \dgwht\email\smtp\Smtp;

class Email {
	private static $Config;
	
	public static function setConfig($config=[]) {
		//邮件服务器
        self::$Config['host'] = isset($config['host']) ? $config['host'] : '';
		//端口
        self::$Config['port'] = isset($config['port']) ? $config['port'] : '25';
		//用户名
        self::$Config['user'] = isset($config['user']) ? $config['user'] : '';
		//密码
        self::$Config['pass'] = isset($config['pass']) ? $config['pass'] : '';
		//发件邮箱
        self::$Config['email'] = isset($config['email']) ? $config['email'] : $config['user'];
	}
	
	public static function send( $email=null, $title='标题', $text='内容' ) {
		if($email==null){
			return "收件人不能为空";
		}
		try {
		    $smtp = new Smtp( self::$Config['host'], self::$Config['port'], true, self::$Config['user'], self::$Config['pass'] );
			$smtp->send( $email, self::Config['email'], $title, $text );
			$ret = $smtp->log;
			unset($smtp);
		} catch ( \Exception $e ) {
			$ret = $e;
		}
		if ( stripos( $ret, '成功' ) ) {
			return true;
		} else {
			return $ret;
		}
	}
	
}