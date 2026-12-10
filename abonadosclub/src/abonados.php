<?php

declare(strict_types=1);

function find_abonados(string $last_name = ''): array
{
    $sql = 'SELECT id, first_name, last_name, email, age FROM abonados';
    $params = [];

    if ($last_name !== '') {
        $sql .= ' WHERE last_name LIKE :last_name';
        $params['last_name'] = '%' . addcslashes($last_name, '%_\\') . '%';
    }

    $statement = db()->prepare($sql . ' ORDER BY id');
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_abonado(int $id): ?array
{
    $statement = db()->prepare('SELECT id, first_name, last_name, email, age FROM abonados WHERE id = :id');
    $statement->execute(['id' => $id]);

    return $statement->fetch() ?: null;
}

function create_abonado(array $data): void
{
    $statement = db()->prepare(
        'INSERT INTO abonados (first_name, last_name, email, age) VALUES (:first_name, :last_name, :email, :age)'
    );
    $statement->execute($data);
}

function update_abonado(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE abonados SET first_name = :first_name, last_name = :last_name, email = :email, age = :age WHERE id = :id'
    );
    $statement->execute($data + ['id' => $id]);
}

function delete_abonado(int $id): void
{
    $statement = db()->prepare('DELETE FROM abonados WHERE id = :id');
    $statement->execute(['id' => $id]);
}

