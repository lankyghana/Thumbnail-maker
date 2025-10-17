<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditsWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'credits_balance',
        'total_earned',
        'total_spent',
    ];

    /**
     * Get the user that owns the wallet.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Add credits to the wallet.
     */
    public function addCredits(int $amount): void
    {
        $this->increment('credits_balance', $amount);
        $this->increment('total_earned', $amount);
    }

    /**
     * Deduct credits from the wallet.
     */
    public function deductCredits(int $amount): bool
    {
        if ($this->credits_balance >= $amount) {
            $this->decrement('credits_balance', $amount);
            $this->increment('total_spent', $amount);
            return true;
        }
        return false;
    }

    /**
     * Check if user has enough credits.
     */
    public function hasCredits(int $amount): bool
    {
        return $this->credits_balance >= $amount;
    }
}