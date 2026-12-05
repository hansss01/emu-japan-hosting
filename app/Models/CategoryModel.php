<?php

class CategoryModel extends Model
{
    protected string $table = 'categories';

    public function all()
    {
        return $this->allQuery(

            "SELECT * FROM categories"

        );
    }
}