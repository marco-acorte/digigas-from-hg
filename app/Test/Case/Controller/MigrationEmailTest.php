<?php
App::uses('CakeTestCase', 'TestSuite');
App::uses('CakeEmail', 'Network/Email');

class MigrationEmailTest extends CakeTestCase {
	public function testHtmlEmailUsesApplicationTemplateAndLayout() {
		$oldHost = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : null;
		$_SERVER['HTTP_HOST'] = 'localhost';

		$email = new CakeEmail();
		$result = $email->transport('Debug')
			->from('sender@example.test')
			->to('recipient@example.test')
			->subject('Migration test')
			->template('default', 'default')
			->emailFormat('html')
			->send('Migration email body');

		if ($oldHost === null) {
			unset($_SERVER['HTTP_HOST']);
		} else {
			$_SERVER['HTTP_HOST'] = $oldHost;
		}

		$this->assertContains('<p> Migration email body</p>', $result['message']);
		$this->assertContains('digigas3', $result['message']);
	}
}
