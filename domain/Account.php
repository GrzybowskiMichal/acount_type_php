<?php

namespace Domain;

/**
 * Account represents a domain user account.
 */
class Account
{
    private int $id;
    private ?int $clientId;

    public function __construct(int $id, ?int $clientId = null)
    {
        $this->id = $id;
        $this->clientId = $clientId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getClientId(): ?int
    {
        return $this->clientId;
    }
}