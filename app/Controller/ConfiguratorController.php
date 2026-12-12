<?php
class ConfiguratorController extends AppController {
	var $name = 'Configurator';
	var $uses = array('Configurator');
	var $components = array('Files');

	function beforeFilter() {
		$this->logo_dir_path = WWW_ROOT . 'img'.DS.'logo'.DS;
		$this->logo_dir = '/img'.DS.'logo'.DS;

		$this->set('title_for_layout', __('Configurazione'));

		return parent::beforeFilter();
	}

	function admin_index() {
		if(!empty($this->request->data)) {
			$this->request->data = $this->request->data['Configurator'];
			if($this->request->data['GAS']['image']['error'] == 0) {
				if($this->Files->saveAs($this->request->data['GAS']['image'], null, $this->logo_dir_path, false)) {
					$this->request->data['GAS']['image'] = $this->logo_dir . $this->request->data['GAS']['image']['name'];
				}				
			} else {
				unset($this->request->data['GAS']['image']);
			}
			$this->request->data = $this->_flatArray($this->request->data);
			if($this->Configurator->saveConfigs($this->request->data)) {
				$this->Session->setFlash(__('Configurazione salvata!'));
				$this->redirect(array('controller' => 'configurator', 'action' => 'index'));
			} else {
				$this->Session->setFlash(__('Si è verificato un errore'));
			}
		}
	}

	function admin_clear_cache() {
		if(Cache::clear()) {
			$this->Session->setFlash(__('Configurazione ripristinata'));
		} else {
			$this->Session->setFlash(__('Errore, non riesco a svuotare la cache'));
		}
		$this->redirect(array('controller' => 'configurator', 'action' => 'index'));
	}

	function admin_empty() {
		$this->Configurator->deleteAll(array('1' => '1'));
		Cache::clear();
		$this->Session->setFlash(__('La configurazione è stata completamente rimossa'));
		$this->redirect(array('controller' => 'configurator', 'action' => 'index'));
	}

	function _flatArray($data, $prefix = false) {
		$return = array();
		foreach($data as $key => $value) {
			if(is_array($value)) {
				$_return = $this->_flatArray($value, $key);
				$return = array_merge($return, $_return);
			} else {
				if($prefix) {
					$key = $prefix . '.' . $key;
				}
				$return[$key] = $value;
			}
		}
		return $return;
	}
}