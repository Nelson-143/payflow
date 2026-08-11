<?php
namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Scopes\AccountScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;


use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use CrudTrait;

    use HasRoles; // Add this trait
    use HasApiTokens, HasFactory, Notifiable;
     protected $guard_name = 'web';

    protected $with = [
        'account',
        'roles',
    ];

    protected $fillable = [
        'uuid',
        'photo',
        'name',
        'username',
        'email',
        'password',
        'store_name',
        'store_address',
        'store_phone',
        'store_email',
        'is_banned',
        'branch_id',
        'account_id',
       // Add this field
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Generate a UUID and assign it to the uuid field
            $user->uuid = (string) Str::uuid();
        });
    }
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'account_id' => 'integer', // Cast account_id to integer
    ];

    /**
     * Get the employee record associated with the user.
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }
    public function scopeSearch($query, $value): void
    {
        $query->where('name', 'like', "%{$value}%")
            ->orWhere('email', 'like', "%{$value}%");
    }

    public function getRouteKeyName(): string
    {
        return 'name';
    }

    // for the roles manager


    public function getIsAdminAttribute()
    {
        return $this->role === 'admin'; // Adjust based on your roles implementation
    }

    // for the branches
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // the relationship with the Account modelS
   public function account()
{
    return $this->belongsTo(\App\Models\Account::class);  // Full namespace
}

    public function emailVerification()
    {
        return $this->hasOne(EmailVerification::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'notifiable_id')->where('notifiable_type', self::class);
    }

    public function isDeveloper()
    {
        return $this->role === 'developer'; // Adjust based on your role system
    }

    //locations of our users
    public function geocodeAddress()
{
    if (!$this->store_address) return;

    $response = Http::get('https://nominatim.openstreetmap.org/search', [
        'q' => $this->store_address,
        'format' => 'json',
        'limit' => 1
    ]);

    if ($response->successful() && count($response->json()) > 0) {
        $data = $response->json()[0];
        $this->update([
            'latitude' => $data['lat'],
            'longitude' => $data['lon']
        ]);
    }
}

}
