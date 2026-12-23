<?php

class User {
    private $id;
    private $name;
    private $phone;
    private $email;
    private $role;

    public function __construct($id, $name, $phone, $email, $role) {
        $this->id = $id;
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getPhone() { return $this->phone; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }

    
    public function getInitials() {
        $parts = explode(" ", $this->name);
        $initials = "";
        foreach ($parts as $p) {
            if ($p !== "" && strlen($initials) < 2) {
                $initials = $initials . strtoupper($p[0]);
            }
        }
        return $initials;
    }
}
?>
