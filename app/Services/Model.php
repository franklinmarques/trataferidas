<?php

namespace App\Services;

use App\Interfaces\ModelInterface;
use PDO;

abstract class Model implements ModelInterface
{
    protected static string $tableName;
    protected static string $primaryKeyName = 'id';
    protected array $uniques = [];

    public function parse($data = []): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function find($primaryKeyValue): static
    {
        $pdo = (new Container())->get('pdo');
        $tableName = static::$tableName;
        $primaryKeyName = static::$primaryKeyName;
        $statement = $pdo->prepare("SELECT * FROM $tableName WHERE $primaryKeyName = ?");
        $statement->execute([$primaryKeyValue]);
        $this->parse($statement->fetch(PDO::FETCH_ASSOC));
        return $this;
    }

    public function first(array $where): static
    {
        $pdo = (new Container())->get('pdo');
        $tableName = static::$tableName;
        $where = implode(' AND ', $where);
        $primaryKeyName = static::$primaryKeyName;
        $statement = $pdo->prepare("SELECT * FROM $tableName WHERE $where");
        $statement->execute();
        $this->parse($statement->fetch(PDO::FETCH_ASSOC));
        return $this;
    }

    public function asArray(): array
    {
        $vars = get_object_vars($this);
        unset($vars['tableName'], $vars['primaryKeyName'], $vars['uniques']);
        return $vars;
    }
}