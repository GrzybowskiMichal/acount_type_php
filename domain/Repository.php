<?php

namespace Domain;

/**
 * Repository defines the methods required for domain account data access.
 */
interface Repository
{
    /**
     * Begin a new transaction.
     *
     * @return Transaction
     * @throws \Exception
     */
    public function beginTx(): Transaction;

    /**
     * Retrieve one account by ID.
     *
     * @param int $id
     * @return Account|null
     * @throws \Exception
     */
    public function oneAccountByID(int $id): ?Account;

    /**
     * Update specified fields of an account within a transaction.
     *
     * @param Transaction $tx
     * @param int $id
     * @param array<string, mixed> $records
     * @return void
     * @throws \Exception
     */
    public function updateFieldsWithTx(Transaction $tx, int $id, array $records): void;
}