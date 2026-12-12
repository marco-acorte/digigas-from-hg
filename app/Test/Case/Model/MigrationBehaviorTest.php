<?php
App::uses('CakeTestCase', 'TestSuite');
App::uses('ModelBehavior', 'Model');
App::uses('CommentableBehavior', 'Model/Behavior');
App::uses('MultipleUploadBehavior', 'Model/Behavior');

class MigrationBehaviorTest extends CakeTestCase {
	public function testCommentableAllowsExistingRecordToSave() {
		$model = new stdClass();
		$model->name = 'Product';
		$model->data = array('Product' => array('id' => 1));
		$behavior = new CommentableBehavior();

		$this->assertTrue($behavior->beforeSave($model));
	}

	public function testMultipleUploadAllowsSaveWithoutFile() {
		$model = new stdClass();
		$model->name = 'Product';
		$model->data = array('Product' => array('id' => 1));
		$behavior = new MultipleUploadBehavior();
		$behavior->settings = array('Product' => array('defaultSettings' => array()));

		$this->assertTrue($behavior->beforeSave($model));
	}
}
