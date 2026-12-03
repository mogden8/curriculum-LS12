<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('email', 'invitation_token', 'accepted', 'accepted_at')]
class Invite extends Model
{
    use HasFactory;

    // Generate Token
    public function generateToken()
    {
        $token = random_bytes(32);
        $token = bin2hex($token);
        $this->invitation_token = $token;
    }

    public function getRouteKey()
    {
        return 'invitation_token';
    }
}
