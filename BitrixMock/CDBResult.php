<?php

class CDBResult
{
    private $rows = array();
    private $position = 0;

    public function __construct($rows = array())
    {
        $this->rows = array_values($rows);
    }

    public function Fetch()
    {
        if (!isset($this->rows[$this->position])) {
            return false;
        }

        $row = $this->rows[$this->position];
        $this->position++;

        return $row;
    }

    public function SelectedRowsCount()
    {
        return count($this->rows);
    }

    public function GetNext()
    {
        return $this->Fetch();
    }
}
