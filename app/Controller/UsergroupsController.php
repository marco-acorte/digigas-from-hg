<?php
class UsergroupsController extends AppController {

	var $name = 'Usergroups';

    function beforeFilter()
    {
        parent::beforeFilter();

        $this->set('activemenu_for_layout', 'users');
		$this->set('title_for_layout', __('Gruppi di utenti'));

        $this->Auth->deny($this->methods);
    }

	function admin_index() {
		$this->Usergroup->recursive = 0;
        $this->paginate = array('order' => array('lft asc'));
		$this->set('usergroups', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(sprintf(__('%s'), 'Gruppo utenti'));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('usergroup', $this->Usergroup->read(null, $id));
	}

	function admin_add() {
		if (!empty($this->request->data)) {
			$this->Usergroup->create();
			if ($this->Usergroup->save($this->request->data)) {
				$this->Session->setFlash(sprintf(__('Il %s è stata salvato'), 'gruppo utenti'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(sprintf(__('Non è stato possibile salvare il %s. Prova di nuovo.'), 'gruppo utenti'));
			}
		}

        $parents = $this->Usergroup->generatetreelist(array(), '{n}.Usergroup.id', '{n}.Usergroup.name', ' - ');
        $this->set(compact('parents'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->request->data)) {
			$this->Session->setFlash(sprintf(__('%s non valido'), 'Gruppo utenti'));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->request->data)) {
			if ($this->Usergroup->save($this->request->data)) {
				$this->Session->setFlash(sprintf(__('Il %s è stata salvato'), 'gruppo utenti'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(sprintf(__('Non è stato possibile salvare il %s. Prova di nuovo.'), 'gruppo utenti'));
			}
		}
		if (empty($this->request->data)) {
			$this->request->data = $this->Usergroup->read(null, $id);
		}
        
        $parents = $this->Usergroup->generatetreelist(array(
            'not' => array('and' =>array(
                'Usergroup.lft >=' => $this->request->data['Usergroup']['lft'],
                'Usergroup.rght <=' => $this->request->data['Usergroup']['rght']
            ))), '{n}.Usergroup.id', '{n}.Usergroup.name', ' - ');
        $this->set(compact('parents'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(sprintf(__('Id non valido per il %s'), 'gruppo utenti'));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Usergroup->delete($id)) {
			$this->Session->setFlash(sprintf(__('%s eliminato'), 'Gruppo utenti'));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(sprintf(__('Il %s non è stato eliminato'), 'gruppo utenti'));
		$this->redirect(array('action' => 'index'));
	}
}
?>