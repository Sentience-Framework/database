<?php

namespace Sentience\Database\Queries\Objects;

use Sentience\Database\Queries\Enums\ChainEnum;
use Sentience\Database\Queries\Enums\ConditionEnum;
use Sentience\Database\Queries\Query;

class RawCondition extends Statement
{
    public function __construct(
        string $sql,
        array $values,
        public ChainEnum $chain
    ) {
        parent::__construct($sql, $values);

        $this->namedParamsToQuestionMarks();
    }

    public function toCondition(): Condition
    {
        return new Condition(
            ConditionEnum::Raw,
            null,
            Query::expression($this->statement, $this->params),
            $this->chain
        );
    }
}
