<?php

namespace Vboopproject;

class User
{
    private string $username;
    private string $email;
    private string $password;

    public function setUser(string $username, string $email, string $password): void
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * @return string
     */
    public function getUsername(): string
    {
        return $this->username;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
}