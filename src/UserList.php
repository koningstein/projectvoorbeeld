<?php

namespace Vboopproject;

class UserList
{
    private array $users = [];

    public function addUser(User $user): void
    {
        $this->users[] = $user;
    }
}