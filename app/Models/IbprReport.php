<?php

namespace App\Models;

use App\Enums\ControlType;
use App\Enums\IbprReportStatus;
use App\Enums\PhotoPhase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class IbprReport extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'report_code',
        'report_date',
        'reporter_id',
        'division_id',
        'division_line_id',
        'location_note',
        'hazard_factors',
        'description',
        'cause',
        'effect',
        'existing_control',
        'planned_control',
        'control_type',
        'severity_value',
        'likelihood_value',
        'frequency_value',
        'risk_point',
        'risk_level_id',
        'repair_description',
        'repair_pic_division_id',
        'repair_plan_date',
        'repair_done_date',
        'status',
        'submitted_at',
        'verified_at',
        'rejected_at',
        'rejection_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'hazard_factors' => 'array',
            'control_type' => ControlType::class,
            'severity_value' => 'integer',
            'likelihood_value' => 'integer',
            'frequency_value' => 'integer',
            'risk_point' => 'integer',
            'repair_plan_date' => 'date',
            'repair_done_date' => 'date',
            'status' => IbprReportStatus::class,
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * @return BelongsTo<Division, $this>
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * @return BelongsTo<DivisionLine, $this>
     */
    public function divisionLine(): BelongsTo
    {
        return $this->belongsTo(DivisionLine::class);
    }

    /**
     * @return BelongsTo<Division, $this>
     */
    public function repairPicDivision(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'repair_pic_division_id');
    }

    /**
     * @return BelongsTo<RiskLevel, $this>
     */
    public function riskLevel(): BelongsTo
    {
        return $this->belongsTo(RiskLevel::class);
    }

    /**
     * @return HasMany<IbprReportPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(IbprReportPhoto::class, 'report_id');
    }

    /**
     * @return HasMany<IbprReportPhoto, $this>
     */
    public function beforePhotos(): HasMany
    {
        return $this->hasMany(IbprReportPhoto::class, 'report_id')
            ->where('phase', PhotoPhase::Before->value);
    }

    /**
     * @return HasMany<IbprReportPhoto, $this>
     */
    public function afterPhotos(): HasMany
    {
        return $this->hasMany(IbprReportPhoto::class, 'report_id')
            ->where('phase', PhotoPhase::After->value);
    }

    /**
     * @return HasMany<IbprReportVerification, $this>
     */
    public function verifications(): HasMany
    {
        return $this->hasMany(IbprReportVerification::class, 'report_id');
    }
}
