<?php

namespace Application\Command;

/**
 * ChangeAccountType represents a command to change an account's type.
 */
class ChangeAccountType
{
    public int $accountId;
    public string $newAccountType;

    public function __construct(int $accountId, string $newAccountType)
    {
        $this->accountId = $accountId;
        $this->newAccountType = $newAccountType;
    }
}
