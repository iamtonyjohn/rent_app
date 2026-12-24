<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    public const MODES = ['cash', 'upi', 'bank', 'cheque'];

    protected $fillable = ['member_id', 'house_id', 'amount', 'paid_on', 'mode', 'note', 'collected_by'];

    public static function rules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|integer|min:1',
            'paid_on' => 'required|date_format:Y-m-d|before_or_equal:today',
            'mode' => 'required|in:' . implode(',', self::MODES),
            'note' => 'nullable|string|max:255',
        ];
    }

    /** Save a new payment against the member's current house, with an audit entry. */
    public static function record(array $data, int $collectorId): self
    {
        $data['house_id'] = Member::findOrFail($data['member_id'])->house_id;
        $data['collected_by'] = $collectorId;

        $payment = static::create($data);
        AuditLog::record($payment, 'create');

        return $payment;
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
}
