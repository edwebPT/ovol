<?php

namespace App\DTOS\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['email'],
            Hash::make($data['password'])
        );
    }
}
