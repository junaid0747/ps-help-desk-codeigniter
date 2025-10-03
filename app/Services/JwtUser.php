<?php

// app/Services/JwtUser.php
namespace App\Services;

class JwtUser
{
    protected $user;

    public function setUser($user)
    {
        $this->user = $user;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getUserId()
    {
        return $this->user->id ?? null;
    }
}
