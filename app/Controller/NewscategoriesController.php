<?php
class NewscategoriesController extends AppController {

	var $name = 'Newscategories';
	var $helpers = array('Html', 'Form');

    function beforeFilter()
    {
        $this->set('activemenu_for_layout', 'website');
		$this->set('title_for_layout', __('Categorie per le news'));

        return parent::beforeFilter();
    }

	function admin_index() {
		$this->Newscategory->recursive = 0;
                $this->paginate = array('order' => 'lft asc');
		$this->set('newscategories', $this->paginate());
	}

	function admin_add() {
		if (!empty($this->request->data)) {
			$this->Newscategory->create();
			if ($this->Newscategory->save($this->request->data)) {
				$this->Session->setFlash(__('La categoria di news è stata salvata'));
				$this->redirect(array('action'=>'index'));
			} else {
				$this->Session->setFlash(__('Non è stato possibile salvare la categoria news. Prova di nuovo.'));
			}
		}
        $categories = $this->Newscategory->generatetreelist(array(), '{n}.Newscategory.id', '{n}.Newscategory.name', ' - ');
        $this->set(compact('categories'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->request->data)) {
			$this->Session->setFlash(__('Categoria news non valida'));
			$this->redirect(array('action'=>'index'));
		}
		if (!empty($this->request->data)) {
			if ($this->Newscategory->save($this->request->data)) {
				$this->Session->setFlash(__('La categoria di news è stata salvata'));
				$this->redirect(array('action'=>'index'));
			} else {
				$this->Session->setFlash(__('Non è stato possibile salvare la categoria news. Prova di nuovo.'));
			}
		}
		if (empty($this->request->data)) {
			$this->request->data = $this->Newscategory->read(null, $id);
		}
        $categories = $this->Newscategory->generatetreelist(array(
            'not' => array('and' =>array(
                    'Newscategory.lft >=' => $this->request->data['Newscategory']['lft'],
                    'Newscategory.rght <=' => $this->request->data['Newscategory']['rght']
            ))
        ), '{n}.Newscategory.id', '{n}.Newscategory.name', ' - ');
		$this->set(compact('categories'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Id non valido per la categoria news'));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Newscategory->delete($id)) {
			$this->Session->setFlash(__('Categoria news eliminata'));
			$this->redirect(array('action'=>'index'));
		}
	}

}
?>