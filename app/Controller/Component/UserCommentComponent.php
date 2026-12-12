<?php
class UserCommentComponent extends Component {
	var $controller;

	//called before Controller::beforeFilter()
	function initialize($controller) {
		// saving the controller reference for later use
		$this->controller = $controller;
	}

	//called after Controller::beforeFilter()
	function startup($controller) {
            if(!empty($controller->request->data)
                && isset($controller->request->data['Comment'])) {
                $url = '/' . $controller->request->url;
                $controller->request->data['Comment']['url'] = $url;
                $model = isset($controller->request->data['Comment']['model'])
                    ? $controller->request->data['Comment']['model'] : null;
                $models = $controller->uses === false
                    ? array($controller->modelClass)
                    : (array)$controller->uses;
                if(in_array($model, $models, true)) {
                    if($controller->{$model}->saveComment($controller->request->data)) {
                            $comment_id = $controller->{$model}->Comment->getInsertID();
                            $controller->redirect($url.'#'.$comment_id);
                    } else {
                            $controller->Session->setFlash(__('Si è verificato un errore.'));
                    }
                }
                else {
                    $controller->Session->setFlash(__('Non cercare di imbrogliarmi.'));
                }
            }
	}

        

	//called after Controller::beforeRender()
	function beforeRender($controller) {
            $model = Inflector::singularize($controller->name);
            if(($controller->request->params['action'] == 'view' && $model != "Forum") || $controller->request->params['action'] == 'view_topic'  )
            {
                
                $id = $controller->request->params['pass'][0];
                $controller->{$model}->commentsReaded($id);
            }

        }

	//called after Controller::render()
	function shutdown($controller) {
	}

	//called before Controller::redirect()
	function beforeRedirect($controller, $url, $status=null, $exit=true) {
	}

	function redirectSomewhere($value) {
		// utilizing a controller method
		$this->controller->redirect($value);
	}

}