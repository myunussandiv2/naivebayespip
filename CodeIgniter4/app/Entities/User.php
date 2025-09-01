<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class User extends Entity
{
    // protected $datamap = [];
    // protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id' => 'integer'
    ];

    public function sendVerifyEmail()
    {
        // TODO
    }
    public function getAvatarUrl()
    {
        if ($this->avatar)
            return base_url('uploads/avatar/'.$this->avatar);
            // return '/uploads/avatar/IMG-20240923-WA0001.jpg';
            // dd($this->avatar);
        else
            return get_gravatar($this->email, 80, 'identicon');
            // return 'favicon.ico';
    }
    public function discardPassword()
    {
        $this->attributes['password'] = $this->original['password'];
    }
}
