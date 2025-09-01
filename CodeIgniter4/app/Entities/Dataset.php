<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Dataset extends Entity
{
    protected $casts = [
        'id' => 'integer',
        'created_at' => 'datetime',
    ];

    public function getFileUrl()
    {
        return base_url('datasets/' . $this->filename);
    }

    public function getOriginalName()
    {
        return $this->original_name ?? $this->filename;
    }
}
