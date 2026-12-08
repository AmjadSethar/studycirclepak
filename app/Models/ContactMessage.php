<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A message from the public contact form. Read and managed by admins under "Contact Messages". */
class ContactMessage extends Model
{
    public const STATUSES = ['New', 'Replied', 'Archived'];

    protected $fillable = ['user_id', 'name', 'email', 'subject', 'message', 'status', 'ip_address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
