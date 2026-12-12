<?php
App::uses('Security', 'Utility');

class UsersController extends AppController {

    var $name = 'Users';
    var $paginate = array('order' => array('User.Last_name asc', 'User.first_name Asc'));

    function beforeFilter() {
        parent::beforeFilter();

        $this->set('activemenu_for_layout', 'users');
        $this->set('title_for_layout', __('Utenti'));

        $this->Auth->deny('index', 'edit');
        if ($this->request->action !== 'login' && $this->request->action !== 'password_reset'
            && isset($this->request->data['User']['password'])) {
            $this->request->data['User']['password'] = Security::hash($this->request->data['User']['password'], null, true);
        }
    }

    function login() {
        if ($this->request->is('post')) {
            if ($this->Auth->login()) {
                $this->redirect($this->Auth->redirect());
            }
            $this->Session->setFlash($this->Auth->loginError);
        }
    }

    function logout() {
        $this->redirect($this->Auth->logout());
    }

    function _getUserIdOrLogin() {
        if (!$this->Auth->user()) {
            $this->Session->setFlash(__('Devi fare login per amministrare il tuo profilo'));
            $this->redirect('/users/login');
            return false;
        }

        $id = $this->Auth->user('id');
        return $id;
    }

    //di fatto questa è la funzione view…
    function index() {
        $id = $this->_getUserIdOrLogin();

        $user = $this->User->find('first', array(
                    'conditions' => array('User.id' => $id),
                    'contain' => array('Seller', 'Usergroup.name')
                ));

        $this->set(compact('user'));
        $this->set('title_for_layout', __('Il mio profilo') . ' - ' . Configure::read('GAS.name'));
    }

    function edit() {
        $id = $this->_getUserIdOrLogin();

        if (!$id && empty($this->request->data)) {
            $this->Session->setFlash(__('Utente non valido'));
            $this->redirect(array('action' => 'index'));
        }
        if (!empty($this->request->data)) {
            if ($this->User->save($this->request->data)) {
                $this->Session->setFlash(__('Profilo salvato'));
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('Si è verificato un errore, riprova'));
            }
        }
        if (empty($this->request->data)) {
            $this->request->data = $this->User->read(null, $id);
        }

        $this->set('title_for_layout', __('Modifica il profilo') . ' - ' . Configure::read('GAS.name'));
    }

    function password_reset($hash = false) {
        if (!$hash) {
            $this->Session->setFlash(__('Spiacente, l\'utente non è stato riconosciuto. Contatta l\'amministratore'));
            $this->redirect('/');
        }

        $this->User->recursive = -1;
        $user = $this->User->findByHash($hash);

        if (!empty($this->request->data)) {
            if ($this->request->data['User']['password'] !== $this->request->data['User']['password2']) {
                $this->Session->setFlash(__('Le password non coincidono, riprova'));
                $this->redirect(array('action' => $this->request->action, $hash));
            } else {
                $this->User->id = $user['User']['id'];
                if ($this->User->saveField('password', $this->Auth->password($this->request->data['User']['password']))) {
                    $this->Session->setFlash(__('Ok, password salvata, ora puoi fare login!'));
                    $this->redirect(array('action' => 'login'));
                } else {
                    $this->Session->setFlash(__('Si è verificato un errore, riprova'));
                    $this->redirect(array('action' => $this->request->action, $hash));
                }
            }
        }

        if (empty($user)) {
            $this->Session->setFlash(__('Spiacente, l\'utente non è stato riconosciuto. Contatta l\'amministratore'));
            $this->redirect('/');
        }

        if ($user['User']['active'] != 1) {
            $this->Session->setFlash(__('Spiacente, l\'utente non è attivo. Contatta l\'amministratore'));
            $this->redirect('/');
        }

        $this->set('user', $user);
        $this->set('title_for_layout', __('Imposta la tua password') . ' - ' . Configure::read('GAS.name'));
    }

    function admin_index($role = null) {
        $this->User->recursive = 0;

        if (!is_null($role) && is_numeric($role)) {
            $this->paginate = am($this->paginate, array('conditions' => array('role' => $role)));
            $this->set('role', Configure::read('roles.' . $role));
        }

        if (isset($this->request->params['named']['active'])) {
            $this->paginate = am($this->paginate, array('conditions' => array('User.active' => $this->request->params['named']['active'])));
        }

        if (isset($this->request->params['named']['family'])) {
            $this->paginate = am($this->paginate, array('conditions' => array(
                            'or' => array(
                                'User.id' => $this->request->params['named']['family'],
                                'User.parent_id' => $this->request->params['named']['family']
                        )),
                        'order' => 'User.parent_id asc'));
        }

        $fathers = $this->User->getFathers('list');
        if (isset($this->request->params['named']['fathers'])) {
            $this->paginate = am($this->paginate, array('conditions' => array('User.id' => array_keys($fathers))));
        }

        $users = $this->paginate();

        $familiesCount = $this->User->find('count', array('conditions' => array('User.parent_id' => null)));

        $this->set(compact('users', 'familiesCount', 'fathers'));
    }

    function admin_search($key = false) {
        if (!$key && empty($this->request->data)) {
            $this->Session->setFlash('Nessuna chiave di ricerca specificata');
            $this->redirect($this->referer());
        }

        if (!$key && !empty($this->request->data)) {
            $key = Inflector::slug($this->request->data['Search']['key']);
            $this->redirect(array('action' => 'search', $key));
        }

        $key = strtolower(Inflector::humanize($key));
        $users = $this->User->find('all', array(
                    'conditions' => array(
                        'or' => array(
                            'first_name LIKE ' => '%' . $key . '%',
                            'last_name LIKE ' => '%' . $key . '%',
                            'username LIKE ' => '%' . $key . '%',
                            'email LIKE ' => '%' . $key . '%',
                        )
                    ),
                    'recursive' => -1
                ));

        $fathers = $this->User->getFathers('list');

        $this->set(compact('users', 'key', 'fathers'));
    }

    function admin_add() {
        if (!empty($this->request->data)) {
            if ($this->request->data['User']['parent_id']) {
                $this->request->data['User']['mouths_to_feed'] = 0;
            } else {
                if($this->request->data['User']['mouths_to_feed']<1)
                    $this->request->data['User']['mouths_to_feed'] = 1;
            }

            $this->User->create();
            if ($this->User->save($this->request->data)) {

                //mando una mail di notifica all'utente
                $this->User->recursive = -1;
                $user = $this->User->read(null, $this->User->id);
                $users = array($user);
                $this->_send_users_notification($users);

                $this->Session->setFlash(sprintf(__("L'%s è stata salvato"), 'utente'));
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(sprintf(__("Non è stato possibile salvare l'%s. Prova di nuovo."), 'utente'));
            }
        }

        $families = $this->User->find('list', array('conditions' => array('User.parent_id' => null), 'order' => 'User.last_name asc'));

        $roles = Configure::read('roles');

        $usergroups = $this->User->Usergroup->generatetreelist(array('Usergroup.active' => 1), '{n}.Usergroup.id', '{n}.Usergroup.name', ' - ');

        $this->set(compact('families', 'roles', 'usergroups'));
    }

    function admin_addseller() {
        if (!empty($this->request->data)) {
            $this->User->create();
            if ($this->User->save($this->request->data)) {

                //mando una mail di notifica all'utente
                $this->User->recursive = -1;
                $user = $this->User->read(null, $this->User->id);
                $users = array($user);
                $this->_send_users_notification($users);

                $this->Session->setFlash(sprintf(__("L'%s è stata salvato"), 'utente'));
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(sprintf(__("Non è stato possibile salvare l'%s. Prova di nuovo."), 'utente'));
            }
        }

        $families = $this->User->find('list', array('conditions' => array('User.parent_id' => null), 'order' => 'User.last_name asc'));

        $usergroups = $this->User->Usergroup->generatetreelist(array('Usergroup.active' => 1), '{n}.Usergroup.id', '{n}.Usergroup.name', ' - ');

        $sellers = $this->User->Seller->find('list');

        $this->set(compact('families', 'usergroups', 'sellers'));
    }

    function admin_edit($id = null) {
        if (!$id && empty($this->request->data)) {
            $this->Session->setFlash(sprintf(__('%s non valido'), 'Utente'));
            $this->redirect(array('action' => 'index'));
        }
        if (!empty($this->request->data)) {
           if ($this->request->data['User']['parent_id']) {
                $this->request->data['User']['mouths_to_feed'] = 0;
            } else {
                if($this->request->data['User']['mouths_to_feed']<1)
                    $this->request->data['User']['mouths_to_feed'] = 1;
            }
            if ($this->User->save($this->request->data)) {
                $this->Session->setFlash(sprintf(__("L'%s è stata salvato"), 'utente'));
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(sprintf(__("Non è stato possibile salvare l'%s. Prova di nuovo."), 'utente'));
            }
        } else {
            $this->request->data = $this->User->read(null, $id);
        }

        $userChildren = $this->User->find('count', array('conditions' => array('User.parent_id' => $this->request->data['User']['id'])));
        if ($userChildren == 0) {
            //l'utente non è un capofamiglia
            $families = $this->User->find('list', array('conditions' => array('User.parent_id' => null), 'order' => 'User.last_name asc'));
        } else {
            //l'utente è già un capofamiglia e non può essere assegnato a un'altr famiglia
            $families = array();
        }

        $roles = Configure::read('roles');

        $usergroups = $this->User->Usergroup->generatetreelist(array('Usergroup.active' => 1), '{n}.Usergroup.id', '{n}.Usergroup.name', ' - ');

        $this->set(compact('families', 'roles', 'usergroups'));

        if ($this->request->data['User']['role'] == 2) {
            $sellers = $this->User->Seller->find('list');
            $this->set('sellers', $sellers);

            $this->render('admin_editseller');
        }
    }

    function admin_delete($id = null) {
        if (!$id) {
            $this->Session->setFlash(sprintf(__("Id  non valido per l'%s"), 'utente'));
            $this->redirect(array('action' => 'index'));
        }
        if ($this->User->delete($id)) {
            $this->Session->setFlash(sprintf(__('%s eliminato'), 'Utente'));
            $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(sprintf(__("L'%s non è stato eliminato"), 'utente'));
        $this->redirect(array('action' => 'index'));
    }

    function admin_mail_users_notification($id = false) {
        if (!$id) {
            $users = $this->User->getActiveUsers();
        } else {
            $this->User->recursive = -1;
            $user = $this->User->read(null, $id);
            $users = array($user);
        }

        $this->_send_users_notification($users);

        $this->redirect(array('action' => 'index'));
    }

    function _send_users_notification($users) {
        if (!$users) {
            return false;
        }

        foreach ($users as $user) {
            $this->Email->reset();

            $this->Email->to = $user['User']['email'];
            $this->Email->subject = '[' . Configure::read('GAS.name') . '] ' . __('Come attivare il tuo account');
            $this->Email->from = Configure::read('email.from');
            $this->Email->sendAs = 'html';
            $this->Email->template = 'admin_mail_users_notification';

            $this->set(compact('user'));

            if (!$this->Email->send()) {
                $this->log($this->name . '->' . $this->request->action . ' email not sent to: ' . $user['User']['email'], 'users_mail_errors');
                $errors[] = $user;
            }
        }

        if (empty($errors)) {
            $this->Session->setFlash(__('Tutte le email sono state inviate correttamente'));
        } else {
            $this->Session->setFlash(__('Si sono verificati degli errori nell\'invio delle email'));
        }
    }

}
?>