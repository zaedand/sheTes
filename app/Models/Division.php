<?php

namespace App\Models;

use App\Enums\ApproverRole;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Division extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'target_karyawan',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_karyawan' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<DivisionLine, $this>
     */
    public function lines(): HasMany
    {
        return $this->hasMany(DivisionLine::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<DivisionApprover, $this>
     */
    public function approvers(): HasMany
    {
        return $this->hasMany(DivisionApprover::class);
    }

    /**
     * @return HasMany<DivisionApprover, $this>
     */
    public function activeSupervisors(): HasMany
    {
        return $this->hasMany(DivisionApprover::class)
            ->where('approver_role', ApproverRole::Supervisor->value)
            ->where('is_active', true)
            ->with('user');
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Display string for active supervisor(s), e.g. "Jupron/Wahyu".
     *
     * @return Attribute<string, never>
     */
    protected function supervisorDisplayName(): Attribute
    {
        return Attribute::get(function (): string {
            $approvers = $this->relationLoaded('activeSupervisors')
                ? $this->activeSupervisors
                : $this->activeSupervisors()->get();

            return $approvers
                ->map(fn (DivisionApprover $approver): ?string => $approver->user?->name)
                ->filter()
                ->values()
                ->implode('/');
        });
    }
}
