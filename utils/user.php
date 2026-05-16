<?php
declare(strict_types=1);

namespace utils\user;

class User{
    public function __construct(
        public readonly int $id,
        public string $email,
        public array $roles = [],
        private string $hash_password
    ){}

    public function has_role(string $role): bool{
        return in_array($role, $this->roles);
    }
}