<?php

namespace App\Exceptions;

use Exception;

class CategoryHasTasksException extends Exception
{
    protected $message = 'Impossible de supprimer cette catégorie car elle a des tâches associées.';
}
