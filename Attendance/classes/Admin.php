<?php
// classes/Admin.php
require_once __DIR__ . '/User.php';

class Admin extends User {
    public function __construct(int $id = 0, string $name = "", string $email = "") {
        parent::__construct($id, $name, $email, 'admin');
    }
}
