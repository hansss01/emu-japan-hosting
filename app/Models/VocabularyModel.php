<?php

class VocabularyModel extends Model
{
    protected string $table = 'vocabularies';

    public function all()
    {
        return $this->allQuery(

            "SELECT * FROM vocabularies"

        );
    }

    public function byLevel($level)
    {
        return $this->allQuery(

            "SELECT * FROM vocabularies

             WHERE level_id='$level'"

        );
    }
}