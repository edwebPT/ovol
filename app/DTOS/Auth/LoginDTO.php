<?php

namespace App\DTOS\Auth;
use Illuminate\Support\Facades\Hash;
class LoginDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['email'],
            $data['password']
        );
    }
}
