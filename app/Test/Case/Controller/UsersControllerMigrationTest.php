<?php
App::uses('AppController', 'Controller');
App::uses('UsersController', 'Controller');
App::uses('CakeTestCase', 'TestSuite');
App::uses('CakeRequest', 'Network');
App::uses('CakeResponse', 'Network');

class MigrationAuthStub {
	public $authorize;
	public $authenticate;
	public $loginAction;
	public $loginError = 'Invalid login';
	public $loginResult = false;

	public function user($key = null) {
		return null;
	}

	public function allow($action = null) {}
	public function deny($action = null) {}

	public function login() {
		return $this->loginResult;
	}

	public function redirect() {
		return '/admin';
	}
}

class MigrationSessionStub {
	public $message;

	public function setFlash($message) {
		$this->message = $message;
	}
}

class MigrationUsersController extends UsersController {
	public $redirectedTo;

	public function _loadConfig() {}
	public function _emailSetUp() {}

	public function redirect($url, $status = null, $exit = true) {
		$this->redirectedTo = $url;
	}
}

class UsersControllerMigrationTest extends CakeTestCase {
	private $controller;
	private $requestMethod;

	public function setUp() {
		parent::setUp();
		$this->requestMethod = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : null;
		$_SERVER['REQUEST_METHOD'] = 'POST';
		$request = new CakeRequest('users/login', false);
		$request->params = array('action' => 'login');
		$this->controller = new MigrationUsersController($request, new CakeResponse());
		$this->controller->Auth = new MigrationAuthStub();
		$this->controller->Session = new MigrationSessionStub();
	}

	public function tearDown() {
		if ($this->requestMethod === null) {
			unset($_SERVER['REQUEST_METHOD']);
		} else {
			$_SERVER['REQUEST_METHOD'] = $this->requestMethod;
		}
		unset($this->controller);
		parent::tearDown();
	}

	public function testAuthenticationKeepsActiveUserScope() {
		$this->controller->beforeFilter();
		$this->assertEquals(array('Controller'), $this->controller->Auth->authorize);
		$this->assertEquals(
			array('Form' => array('scope' => array('User.active' => 1))),
			$this->controller->Auth->authenticate
		);
	}

	public function testSuccessfulLoginRedirects() {
		$this->controller->Auth->loginResult = true;
		$this->controller->login();
		$this->assertEquals('/admin', $this->controller->redirectedTo);
	}

	public function testFailedLoginShowsError() {
		$this->controller->login();
		$this->assertEquals('Invalid login', $this->controller->Session->message);
		$this->assertNull($this->controller->redirectedTo);
	}

	public function testProfilePasswordIsHashedButLoginPasswordIsNot() {
		$this->controller->request->params['action'] = 'edit';
		$this->controller->request->data = array('User' => array('password' => 'test-password'));
		$this->controller->beforeFilter();
		$this->assertEquals(
			Security::hash('test-password', null, true),
			$this->controller->request->data['User']['password']
		);

		$this->controller->request->params['action'] = 'login';
		$this->controller->request->data['User']['password'] = 'test-password';
		$this->controller->beforeFilter();
		$this->assertEquals('test-password', $this->controller->request->data['User']['password']);
	}
}
