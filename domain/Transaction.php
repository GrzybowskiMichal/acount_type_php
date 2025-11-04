<?php

namespace Domain;

/**
 * Transaction is an interface representing basic domain transaction operations: commit & rollback.
 */
interface Transaction
{
    /**
     * Commit the transaction.
     *
     * @return void
     * @throws \Exception
     */
    public function commit(): void;

    /**
     * Rollback the transaction.
     *
     * @return void
     * @throws \Exception
     */
    public function rollback(): void;
}