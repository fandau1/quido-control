<?php

namespace App\Enums;

enum Permission: string
{
    case READ = 'r';
    case WRITE = 'w';
    case READ_WRITE = 'rw';
};
