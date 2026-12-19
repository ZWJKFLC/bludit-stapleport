<?php
use Stapleport\Tips\Tips;


class pluginStapleport extends Plugin
{
    public function beforeAll()
    {
        require_once __DIR__."/src/Tips.php";
        Tips::route();
    }

    public function pageEnd()
    {
        echo Tips::button();
    }
}
