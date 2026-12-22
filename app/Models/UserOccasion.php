<?php

namespace App\Models;

use App\Support\OccasionDate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class UserOccasion extends Model
{
    use HasFactory;

    protected $fillable = ['occasion_id', 'date', 'remind_followers', 'visibility', 'reminder_days'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'reminder_days' => 'integer',
            'remind_followers' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function occasion(): BelongsTo
    {
        return $this->belongsTo(Occasion::class);
    }

    public function nextDate(?Carbon $from = null): ?Carbon
    {
        return OccasionDate::next($this->date, $this->occasion->is_recurring, $from);
    }
}
