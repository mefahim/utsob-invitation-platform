<?php

namespace App\Models;

use BadMethodCallException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'audit_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'action',
        'target_type',
        'target_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    /**
     * User who performed or was the subject of the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Target model of the audit entry.
     */
    public function target()
    {
        if ($this->target_type && class_exists($this->target_type)) {
            return $this->belongsTo($this->target_type, 'target_id');
        }

        return null;
    }

    /**
     * Immutability enforcement: Prevent updating existing audit logs.
     */
    public function update(array $attributes = [], array $options = []): bool
    {
        return false;
    }

    /**
     * Immutability enforcement: Prevent deleting audit logs.
     */
    public function delete(): ?bool
    {
        return false;
    }

    /**
     * Record an audit log entry conveniently.
     */
    public static function record(
        string $action,
        ?int $userId = null,
        ?Model $target = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
        ?string $ip = null
    ): self {
        $request = request();

        return static::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'target_type' => $target ? get_class($target) : null,
            'target_id' => $target ? $target->getKey() : null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $ip ?? $ipAddress ?? ($request ? $request->ip() : null),
            'user_agent' => $userAgent ?? ($request ? substr($request->userAgent() ?? '', 0, 500) : null),
        ]);
    }
}
