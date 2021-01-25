<?php
namespace dgwht;

class Email {
	public $Msg;
	private $Config;
	private $EMAIL;
	
	public function __construct($config=[]) {
		//邮件服务器
        $this->Config['host'] = isset($config['host']) ? $config['host'] : '';
		//端口
        $this->Config['port'] = isset($config['port']) ? $config['port'] : '25';
		//用户名
        $this->Config['user'] = isset($config['user']) ? $config['user'] : '';
		//密码
        $this->Config['pass'] = isset($config['pass']) ? $config['pass'] : '';
		//发件邮箱
        $this->Config['email'] = isset($config['email']) ? $config['email'] : $config['user'];
		$this->EMAIL = new \dgwht\email\Smtp( $this->Config['host'], $this->Config['port'], true, $this->Config['user'], $this->Config['pass'] );
	}
	
	public function send( $email=null, $title='标题', $text='内容' ) {
		if($email==null){
			$this->Msg = "收件人不能为空";
			return false;
		}
		try {
			$this->EMAIL->send( $email, $this->Config['email'], $title, $text );
			$ret = $this->EMAIL->log;
		} catch ( \Exception $e ) {
			$ret = $e;
		}
		$this->Msg = $ret;
		if ( stripos( $ret, '成功' ) ) {
			return true;
		} else {
			return false;
		}
	}
	
	
	
}