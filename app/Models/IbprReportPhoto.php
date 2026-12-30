<?php

namespace App\Models;

use App\Enums\PhotoPhase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class IbprReportPhoto extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'report_id',
        'phase',
        'file_path',
        'caption',
        'uploaded_by',
        'uploaded_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phase' => PhotoPhase::class,
            'uploaded_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<IbprReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(IbprReport::class, 'report_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
