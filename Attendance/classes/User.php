<?php
// classes/User.php
abstract class User {
    protected int $id;
    protected string $name;
    protected string $email;
    protected string $role;

    public function __construct(int $id = 0, string $name = "", string $email = "", string $role = "") {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }

    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
}
