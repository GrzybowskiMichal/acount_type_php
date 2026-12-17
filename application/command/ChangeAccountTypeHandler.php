<?php

namespace Application\Command;

use Domain\Repository;
use Exception;

/**
 * ChangeAccountTypeHandler handles changing account types.
 */
class ChangeAccountTypeHandler
{
    public Repository $accountRepository;

    public function __construct(Repository $accountRepository)
    {
        $this->accountRepository = $accountRepository;
    }

    /**
     * Handle changes the account type.
     *
     * @param ChangeAccountType $cmd
     * @return void
     * @throws Exception
     */
    public function handle(ChangeAccountType $cmd): void
    {
        // Normalize the account type to uppercase
        $cmd->newAccountType = strtoupper($cmd->newAccountType);

        // Get the account
        $acc = $this->accountRepository->oneAccountByID($cmd->accountId);

        // Check if the account type is already the same
        if ($acc->getType() === $cmd->newAccountType) {
            return;
        }

        // Don't allow changes for accounts with ClientID less than 1000 (legacy accounts)
        if ($acc->getClientId() < 1000) {
            throw new Exception("legacy accounts cannot change type");
        }

        // Validate account type - only allow specific types
        if ($cmd->newAccountType !== "STANDARD" && $cmd->newAccountType !== "UMA" && $cmd->newAccountType !== "ANNUITY") {
            throw new Exception("invalid account type: " . $cmd->newAccountType);
        }

        if ($acc->getType() === "STANDARD" && ($cmd->newAccountType === "ANNUITY" && $cmd->newAccountType === "UMA")) {
            throw new Exception("cannot change from STANDARD to " . $cmd->newAccountType);
        }

        // Update the account type
        $acc->setType($cmd->newAccountType);

        // Begin transaction
        $tx = $this->accountRepository->beginTx();

        try {
            // Update the account type in the database
            $updateFields = ["type" => $cmd->newAccountType];

            $this->accountRepository->updateFieldsWithTx($tx, $cmd->accountId, $updateFields);

            // Commit transaction
            $tx->commit();
        } catch (Exception $e) {
            $tx->rollback();
            throw $e;
        }
    }
}
