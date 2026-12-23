<?php

namespace App\Interfaces;

interface UserInterface
{
    public function getEmail(): string;
    public function getRole(): string;
   
}