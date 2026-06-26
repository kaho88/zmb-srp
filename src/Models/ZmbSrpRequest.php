<?php

namespace Kaho88\Seat\ZmbSrp\Models;

use Illuminate\Database\Eloquent\Model;
use Seat\Services\Models\Note;
use Seat\Services\Traits\NotableTrait;
use Seat\Web\Models\User;

class ZmbSrpRequest extends Model
{
    use NotableTrait;

    const STATUS_REJECTED = -1;
    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_PAID = 2;
    const STATUS_DELETE = 99;

    protected $table = 'zmb_srp_requests';

    protected $fillable = [
        'user_id',
        'kill_id',
        'kill_hash',
        'character_id',
        'character_name',
        'ship_type_id',
        'ship_type_name',
        'zkb_value',
        'zkb_points',
        'status',
        'approver',
        'submitted_url',
        'zkb_payload',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function note()
    {
        return Note::where('object_type', __CLASS__)
            ->where('object_id', $this->kill_id)
            ->where('title', 'zmb-srp-note')
            ->first();
    }

    public function getStatusLabelAttribute()
    {
        return self::statusLabel($this->status);
    }

    public function getStatusClassAttribute()
    {
        return self::statusClass($this->status);
    }

    public static function statusLabel($status)
    {
        switch ((int) $status) {
            case self::STATUS_REJECTED:
                return 'Rejected';
            case self::STATUS_APPROVED:
                return 'Approved';
            case self::STATUS_PAID:
                return 'Paid Out';
            case self::STATUS_DELETE:
                return 'Pending Deletion';
            case self::STATUS_PENDING:
            default:
                return 'Pending';
        }
    }

    public static function statusClass($status)
    {
        switch ((int) $status) {
            case self::STATUS_REJECTED:
                return 'danger';
            case self::STATUS_APPROVED:
                return 'success';
            case self::STATUS_PAID:
                return 'primary';
            case self::STATUS_DELETE:
                return 'info';
            case self::STATUS_PENDING:
            default:
                return 'warning';
        }
    }
}
