<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $primaryKey = 'member_id';

    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'join_date'];

    protected function casts(): array
    {
        return ['join_date' => 'date'];
    }

    public function getMemberCodeAttribute(): string
    {
        return 'MEM-' . str_pad((string) $this->member_id, 4, '0', STR_PAD_LEFT);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }
}
