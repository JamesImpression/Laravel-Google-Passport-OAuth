<?php

namespace Impression\GooglePassportOAuth\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MCPOAuthConnection extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'connection_name',
        'protected_resource_metadata',
        'authorization_server_url',
        'callback_url',
        'oauth_client_id',
        'oauth_client_secret',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'protected_resource_metadata' => AsArrayObject::class,
    ];

    /**
     * Get the user that owns this MCP OAuth connection.
     */
    public function user(): BelongsTo
    {
        $userModel = config('google-oauth.user_model', \App\Models\User::class);

        return $this->belongsTo($userModel);
    }

    /**
     * Scope to active connections.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to inactive connections.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return \Impression\GooglePassportOAuth\Database\Factories\MCPOAuthConnectionFactory::new();
    }
}
