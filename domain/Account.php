<?php

namespace Domain;

/**
 * Account represents a domain user account.
 */
class Account
{
    private int $id;
    private ?int $clientId;
    private string $type;

    public function __construct(int $id, ?int $clientId = null, string $type = '')
    {
        $this->id = $id;
        $this->clientId = $clientId;
        $this->type = $type;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getClientId(): ?int
    {
        return $this->clientId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }
}