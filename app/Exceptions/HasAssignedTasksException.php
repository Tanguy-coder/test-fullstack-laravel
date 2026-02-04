<?php

namespace App\Exceptions;

use Exception;

class HasAssignedTasksException extends Exception
{
    protected $message = 'Impossible de supprimer une tache deja assignee.';

}
