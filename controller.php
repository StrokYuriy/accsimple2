<?php
require_once 'database.php';
require_once 'models/User.php';
require_once 'models/Contract.php';

class Controller {
    private $db;
    private $user;
    private $contract;

    public function __construct() {
        $this->db = new Database();
        $this->user = new User($this->db);
        $this->contract = new Contract($this->db);
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';
        $type = $_GET['type'] ?? 'contracts';
        $id = $_GET['id'] ?? null;

        switch ($action) {
            case 'create':
                $this->create($type);
                break;
            case 'edit':
                $this->edit($type, $id);
                break;
            case 'delete':
                $this->delete($type, $id);
                break;
            case 'link':
                $this->link();
                break;
            case 'unlink':
                $this->unlink();
                break;
            default:
                $this->showIndex($type, $id);
        }
    }

    private function showIndex($type, $id) {
        $items = [];
        $selectedItem = null;
        $relatedItems = [];

        if ($type === 'contracts') {
            $items = $this->contract->getAll();
            if ($id) {
                $selectedItem = $this->contract->getById($id);
                $relatedItems = $this->contract->getUsersByContractId($id);
            }
        } else {
            $items = $this->user->getAll();
            if ($id) {
                $selectedItem = $this->user->getById($id);
                $relatedItems = $this->user->getContractsByUserId($id);
            }
        }

        $allUsers = $this->user->getAll();
        $allContracts = $this->contract->getAll();

        include 'views/layout.php';
    }

    private function create($type) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($type === 'contracts') {
                $id = $this->contract->create([
                    'name' => $_POST['name'],
                    'amount' => $_POST['amount'] ?: 0
                ]);
            } else {
                $id = $this->user->create([
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name']
                ]);
            }
            header("Location: index.php?type=$type&id=$id");
            exit;
        } else {
            $this->showForm($type, null);
        }
    }

    private function edit($type, $id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($type === 'contracts') {
                $this->contract->update($id, [
                    'name' => $_POST['name'],
                    'amount' => $_POST['amount'] ?: 0
                ]);
            } else {
                $this->user->update($id, [
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name']
                ]);
            }
            header("Location: index.php?type=$type&id=$id");
            exit;
        } else {
            $this->showForm($type, $id);
        }
    }

    private function showForm($type, $id) {
        $item = null;
        if ($id) {
            if ($type === 'contracts') {
                $item = $this->contract->getById($id);
            } else {
                $item = $this->user->getById($id);
            }
        }

        $formTitle = $id ? "Редактирование" : "Создание";
        $formAction = $id ? "index.php?action=edit&type=$type&id=$id" : "index.php?action=create&type=$type";

        include 'views/layout_form.php';
    }

    private function delete($type, $id) {
        if ($type === 'contracts') {
            $this->contract->delete($id);
        } else {
            $this->user->delete($id);
        }
        header("Location: index.php?type=$type");
        exit;
    }

    private function link() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['user_id']) && isset($_POST['contract_id'])) {
                $this->user->linkContract($_POST['user_id'], $_POST['contract_id']);

                if (isset($_POST['contract_id'])) {
                    header("Location: index.php?type=contracts&id=" . $_POST['contract_id']);
                } else {
                    header("Location: index.php?type=users&id=" . $_POST['user_id']);
                }
                exit;
            }
        }
    }

    private function unlink() {
        if (isset($_GET['user_id']) && isset($_GET['contract_id'])) {
            $this->user->unlinkContract($_GET['user_id'], $_GET['contract_id']);
            header("Location: index.php?type=contracts&id=" . $_GET['contract_id']);
            exit;
        }
    }
}
