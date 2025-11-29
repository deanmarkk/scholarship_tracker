<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'course',
        'age',
        'is_admin',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all applications for this user.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get all scholarships through applications (many-to-many).
     */
    public function scholarships()
    {
        return $this->belongsToMany(Scholarship::class, 'applications')
                    ->withPivot('status', 'notes', 'created_at', 'updated_at');
    }

    /**
     * Get the currently accepted scholarship for this user.
     */
    public function currentScholarship()
    {
        return $this->scholarships()->wherePivot('status', 'accepted')->latest('applications.created_at');
    }
}
