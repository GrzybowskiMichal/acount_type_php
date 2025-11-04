<?php

namespace Domain;

/**
 * Account represents a domain user account.
 */
class Account
{
    public int $id;
    public ?int $clientId;

    public function __construct(int $id, ?int $clientId = null)
    {
        $this->id = $id;
        $this->clientId = $clientId;
    }
}