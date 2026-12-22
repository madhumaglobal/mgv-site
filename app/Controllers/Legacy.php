<?php

namespace App\Controllers;

class Legacy extends BaseController
{
    public function run()
    {
        \MgvCi3Kernel::dispatch();
    }
}
