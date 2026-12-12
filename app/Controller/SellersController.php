<?php
class SellersController extends AppController {

	var $name = 'Sellers';

    function beforeFilter()
    {
        parent::beforeFilter();

        $this->set('activemenu_for_layout', 'products');
		$this->set('title_for_layout', __('Produttori'));

        $this->Auth->deny($this->methods);
    }

	function index() {
		$this->paginate = array('conditions' => array('Seller.active' => 1), 'order' => 'Seller.name asc');
		$this->set('sellers', $this->paginate());
        $this->set('title_for_layout', __('Elenco produttori').' - '.Configure::read('GAS.name'));
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(sprintf(__('%s non valido'), 'Fornitore'));
			$this->redirect(array('action' => 'index'));
		}

        $seller = $this->Seller->find('first', array(
            'conditions' => array('Seller.id' => $id),
            'contain' => array('Product')));

		$this->set('seller', $seller);
        $this->set('title_for_layout', $seller['Seller']['name'].' - '.Configure::read('GAS.name'));
	}
    
	function admin_index() {
		$this->Seller->recursive = 0;
		$this->Seller->order = "Name";
		$this->set('sellers', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(sprintf(__('$s non valido'), 'fornitore'));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('seller', $this->Seller->read(null, $id));
	}

	function admin_add() {

		//nego l'accesso agli utenti non amministratori
		if($this->Auth->user('role') > 1) {
			$this->Session->setFlash(__('Non puoi accedere a questa funzione'));
			$this->redirect($this->referer());
		}

		if (!empty($this->request->data)) {
			$this->Seller->create();
			if ($this->Seller->save($this->request->data)) {
				$this->Session->setFlash(sprintf(__('Il %s è stata salvato'), 'venditore'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(sprintf(__('Non è stato possibile salvare il %s. Prova di nuovo.'), 'venditore'));
			}
		}

        $users = $this->Seller->User->find('list', array('conditions' => array('role' => 2)));
        $this->set(compact('users'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->request->data)) {
			$this->Session->setFlash(sprintf(__('%s non valido'), 'fornitore'));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->request->data)) {

            if ($this->Seller->save($this->request->data)) {
				$this->Session->setFlash(sprintf(__('Il %s è stata salvato'), 'fornitore'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(sprintf(__('Non è stato possibile salvare il %s. Prova di nuovo.'), 'fornitore'));
			}
		}
		if (empty($this->request->data)) {
            $this->request->data = $this->Seller->find('first', array(
                'conditions' => array('Seller.id' => $id), 
                'contain' => array('User')));
		}

        $users = $this->Seller->User->find('list', array('conditions' => array('role' => 2)));
        $this->set(compact('users'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(sprintf(__('Id non valido per il %s'), 'fornitore'));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Seller->delete($id)) {
			$this->Session->setFlash(sprintf(__('%s eliminato'), 'Fornitore'));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(sprintf(__('Il %s  non è stato eliminato'), 'Fornitore'));
		$this->redirect(array('action' => 'index'));
	}
}
?>