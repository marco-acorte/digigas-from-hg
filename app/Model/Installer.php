<?php
App::uses('File', 'Utility');
App::uses('Folder', 'Utility');

class Installer extends AppModel {

	var $name = 'Installer';
	var $useTable = false;
	var $writableDirsForInstall = array('Config', 'tmp');
	var $writableDirsForProduction = array('tmp', 'webroot/documents');
	var $sqlFilename = 'digigas.sql';

	function step1($data) {

		//imposto i permessi sulle directories
		if (!$this->setFolderPermissions($this->writableDirsForInstall)) {
			return false;
		}

		//scrivo il file di configurazione del database
		if (!$this->configDatabase($data)) {
			return false;
		}

		//scrivo il file di configurazione config.php
		if (!$this->writeConfig($data)) {
			return false;
		}

		return true;
	}

	function step2($data) {

		//eseguo lo script MySQL
		if(!$this->mySqlInstall()) {
			$this->validationErrors['script_db'] = 'Errore nella compilazione del database';
			return false;
		}
		
		//inserisco i dati di configurazione dell'utente admin
		App::import('model', 'User');
		$User = new User;
		$User->create(array('User' => array(
			'first_name' => $data['admin_first_name'],
			'last_name' => $data['admin_last_name'],
			'username' => $data['admin_username'],
			'password' => Security::hash($data['admin_pwd'], null, true),
			'email' => $data['admin_email'],
			'role' => 0,
			'active' => 1
			)));

		if(!$User->save()) {
			return false;
		}

		//scrivo il file installed.txt nella directory config
		$installedFile = new File(APP . 'Config' . DS . 'installed.txt');
		$installedFile->create();

		//imposto correttamente i permessi sulle directories per la produzione
		if(!$this->setFolderPermissions($this->writableDirsForInstall, '0755')) {
			return false;
		}
		if(!$this->setFolderPermissions($this->writableDirsForProduction, '0755')) {
			return false;
		}

		//tutto ok
		return true;
	}

	function setFolderPermissions($folder, $permission = '0755') {
		if (is_string($folder)) {
			$folder = array($folder);
		}

		$return = true;
		foreach ($folder as $dir) {
			$dir = APP . str_replace('/', DS, $dir);
			//$dir = new Folder($dir, $permission);
			$Folder = new Folder($dir);
			if (!$Folder->chmod($dir, $permission)) {
				$this->validationErrors['dir'][] = 'Attenzione: la directory ' . $dir . ' deve avere i permessi di scrittura';
				$return = false;
			}
		}
		return $return;
	}

	function configDatabase($config) {
		$host = $config['db_host'];
		$port = '3306';
		if (preg_match('/^([^:]+):([0-9]+)$/', $host, $matches)) {
			$host = $matches[1];
			$port = $matches[2];
		}
		try {
			$connection = new PDO(
				'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $config['db_name'],
				$config['db_user'],
				$config['db_pwd']
			);
			$connection = null;
		} catch (PDOException $exception) {
			$this->log('Installer database connection failed.', 'error');
			$this->validationErrors['db_host'] = 'Errore di connessione al database, controlla questo campo';
			$this->validationErrors['db_user'] = 'Errore di connessione al database, controlla questo campo';
			$this->validationErrors['db_pwd'] = 'Errore di connessione al database, controlla questo campo';
			$this->validationErrors['db_name'] = 'Errore di connessione al database, controlla questo campo';
			return false;
		}
		

		$file = new File(APP . 'Config' . DS . 'database.php');

		$tpl = new File(APP . 'Config' . DS . 'database_empty.php');

		$string = $tpl->read();

		$string_to_write = str_replace(
				array('%host%', '%port%', '%login%', '%password%', '%database%'),
				array($host, $port, $config['db_user'], $config['db_pwd'], $config['db_name']),
				$string);

		if($file->write($string_to_write)) {
			return true;
		}

		$this->validationErrors['file'][] = 'Errore durante la scrittura in ' . APP . 'Config' . DS . 'database.php';
		return false;
	}

	function writeConfig($config) {
		$file = new File(APP . 'Config' . DS . 'config.php');

		$tpl = new File(APP . 'Config' . DS . 'config_empty.php');

		$string = $tpl->read();

		$string_to_write = str_replace(
				array('%website_name%', '%website_email%'),
				array($config['website_name'], $config['website_email']),
				$string);

		if($file->write($string_to_write)) {
			return true;
		}

		$this->validationErrors['file'][] = 'Errore durante la scrittura in ' . APP . 'Config' . DS . 'config.php';
		return false;
	}

	function mySqlInstall() {
		$sqlPath = APP . 'Config' . DS . 'sql' . DS;

		$sqlFolder = new Folder($sqlPath);
		$sqlFiles = $sqlFolder->read();
		$sqlFiles = $sqlFiles[1];

		$db = ConnectionManager::getDataSource('default');

        if(!$db->isConnected()) {
            echo 'Could not connect to database. Please check the settings in app/config/database.php and try again';
            $this->validationErrors['script_db'][] = 'Connessione al database fallita';
			return false;
        }

		//eseguo lo script principale
		if(is_file($sqlPath.$this->sqlFilename)) {
			$this->__executeSQLScript($db, $sqlPath.$this->sqlFilename);
		} else {
			$this->validationErrors['script_db'][] = 'Non riesco trovare lo script ' . $sqlPath.$this->sqlFilename . '. Provaci a mano';
			return false;
		}

		foreach($sqlFiles as $sqlFile) {
			if(preg_match('/^update_/', $sqlFile)) {
				$this->__executeSQLScript($db, $sqlPath.$sqlFile);
			}
		}

		return true;
	}

	function __executeSQLScript($db, $fileName) {
        $statements = file_get_contents($fileName);
        $statements = explode(';', $statements);

        foreach ($statements as $statement) {
            if (trim($statement) != '') {
                if(!$db->query($statement)) {
					$this->validationErrors['script_db'][] = 'Errore nell\'esecuzione dello script ' . $fileName;
				}
            }
        }
    }

}