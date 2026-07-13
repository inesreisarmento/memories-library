<?php
error_reporting(E_ALL & ~E_NOTICE);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_file = __DIR__ . '/mock_db.txt';

if (!file_exists($db_file)) {
    file_put_contents($db_file, json_encode(array('users' => array(), 'memories' => array()), JSON_PRETTY_PRINT));
}

$file_content = file_get_contents($db_file);
$file_data = json_decode($file_content, true);

// Código compatível com versões antigas (sem o operador ??)
$_SESSION['mock_users'] = isset($file_data['users']) ? $file_data['users'] : array();
$_SESSION['mock_memories'] = isset($file_data['memories']) ? $file_data['memories'] : array();

function save_mock_db() {
    global $db_file;
    $data = array(
        'users' => $_SESSION['mock_users'],
        'memories' => $_SESSION['mock_memories']
    );
    file_put_contents($db_file, json_encode($data, JSON_PRETTY_PRINT));
}

class MockPreparedStatement {
    private $sql;
    private $params = array();
    public $num_rows = 0;
    public $error = '';

    public function __construct($sql) {
        $this->sql = $sql;
    }

    public function bind_param($types, &...$params) {
        $this->params = $params;
        return true;
    }

    public function execute() {
        // REGISTO
        if (strpos($this->sql, 'INSERT INTO users') !== false) {
            $username = isset($this->params[0]) ? $this->params[0] : '';
            $password = isset($this->params[1]) ? $this->params[1] : '';
            $avatar = (!empty($this->params[2])) ? $this->params[2] : 'images/avatar1.png';

            $id = count($_SESSION['mock_users']) + 1;
            $_SESSION['mock_users'][$id] = array(
                'id' => $id,
                'username' => $username,
                'password' => $password,
                'avatar' => $avatar
            );
            save_mock_db();
            return true;
        }

        // UPDATE USERS
        if (strpos($this->sql, 'UPDATE users') !== false) {
            $user_id = end($this->params);
            if (isset($_SESSION['mock_users'][$user_id])) {
                if (count($this->params) === 4) {
                    $_SESSION['mock_users'][$user_id]['username'] = $this->params[0];
                    $_SESSION['mock_users'][$user_id]['password'] = $this->params[1];
                    $_SESSION['mock_users'][$user_id]['avatar'] = $this->params[2];
                } else {
                    $_SESSION['mock_users'][$user_id]['username'] = $this->params[0];
                    $_SESSION['mock_users'][$user_id]['avatar'] = $this->params[1];
                }
                save_mock_db();
            }
            return true;
        }

        // SELECT USERS
        if (strpos($this->sql, 'FROM users') !== false) {
            $search_val = isset($this->params[0]) ? $this->params[0] : '';
            if (isset($_SESSION['active_search_result'])) {
                unset($_SESSION['active_search_result']);
            }

            $db_file_raw = __DIR__ . '/mock_db.txt';
            if (file_exists($db_file_raw)) {
                $current_data = json_decode(file_get_contents($db_file_raw), true);
                $users_pool = isset($current_data['users']) ? $current_data['users'] : array();
            } else {
                $users_pool = isset($_SESSION['mock_users']) ? $_SESSION['mock_users'] : array();
            }

            foreach ($users_pool as $user) {
                if (strval($user['username']) === strval($search_val) || strval($user['id']) === strval($search_val)) {
                    $this->num_rows = 1;
                    $_SESSION['active_search_result'] = $user;
                    break;
                }
            }
            return true;
        }

        // CRIAR MEMÓRIA
        if (strpos($this->sql, 'INSERT INTO memories') !== false) {
            $id = count($_SESSION['mock_memories']) + 1;
            $_SESSION['mock_memories'][] = array(
                'id' => $id,
                'user_id' => isset($this->params[0]) ? $this->params[0] : 1,
                'title' => isset($this->params[1]) ? $this->params[1] : '',
                'description' => isset($this->params[2]) ? $this->params[2] : '',
                'type' => isset($this->params[3]) ? $this->params[3] : '',
                'media_path' => isset($this->params[4]) ? $this->params[4] : null
            );
            save_mock_db();
            return true;
        }
        return true;
    }

    public function store_result() { return true; }

    public function get_result() {
        $found_data = isset($_SESSION['active_search_result']) ? $_SESSION['active_search_result'] : null;
        return new MockResult($found_data);
    }

    public function close() { return true; }
}

class MockResult {
    private $data;
    public $num_rows = 0;
    public function __construct($data) {
        $this->data = $data;
        $this->num_rows = $data ? 1 : 0;
    }
    public function fetch_assoc() {
        $res = $this->data;
        $this->data = null;
        return $res;
    }
}

class MockQuery {
    private $list;
    public function __construct($list) {
        $this->list = $list;
    }
    public function fetch_assoc() {
        $r = current($this->list);
        next($this->list);
        return $r ? $r : false;
    }
}

class MockMysqli {
    public $error = '';
    public function prepare($sql) {
        return new MockPreparedStatement($sql);
    }
    public function query($sql) {
        $type = '';
        if (preg_match("/type\s*=\s*'([^']+)'/", $sql, $matches)) {
            $type = $matches[1];
        }

        $filtered = array();
        $memories_pool = isset($_SESSION['mock_memories']) ? $_SESSION['mock_memories'] : array();
        foreach ($memories_pool as $mem) {
            if (empty($type) || $mem['type'] === $type) {
                $filtered[] = $mem;
            }
        }
        return new MockQuery($filtered);
    }
    public function close() { return true; }
}

$conn = new MockMysqli();
?>