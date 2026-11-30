<?php

namespace App\DTOs\user;

readonly class EditUserDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $address,
    )
    {
    }
}
