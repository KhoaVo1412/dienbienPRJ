<?php

namespace App\Models\ModelGarden;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;
    protected $table = 'plants';

    protected $fillable = [
        'plantCode',
        'plotID',
        'varietyID',
        'RF_id',
        'year',
        'status',
        'statusTree',
        'lat',
        'lng',
    ];
    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];
    public function scopeWithDistance(Builder $q, float $lat, float $lng): Builder
    {
        $earth = 6371000; // m
        return $q->selectRaw("
            plants.*,
            (? * 2 * ASIN(SQRT(
                POWER(SIN(RADIANS((? - plants.lat) / 2)), 2) +
                COS(RADIANS(?)) * COS(RADIANS(plants.lat)) *
                POWER(SIN(RADIANS((? - plants.lng) / 2)), 2)
            ))) AS distance_m
        ", [$earth, $lat, $lat, $lng]);
    }

    /**
     * Lọc trong bán kính (m) + bounding box để giảm tập
     */
    public function scopeWithinRadius(Builder $q, float $lat, float $lng, int $radiusMeters): Builder
    {
        $earth = 6371000;
        $deltaLat = $radiusMeters / 111320; // ~ m/deg
        $deltaLng = $radiusMeters / (111320 * max(cos(deg2rad($lat)), 0.000001));

        return $q->whereNotNull('lat')
            ->whereNotNull('lng')
            ->whereBetween('lat', [$lat - $deltaLat, $lat + $deltaLat])
            ->whereBetween('lng', [$lng - $deltaLng, $lng + $deltaLng])
            ->selectRaw("
                    plants.*,
                    (? * 2 * ASIN(SQRT(
                        POWER(SIN(RADIANS((? - plants.lat) / 2)), 2) +
                        COS(RADIANS(?)) * COS(RADIANS(plants.lat)) *
                        POWER(SIN(RADIANS((? - plants.lng) / 2)), 2)
                    ))) AS distance_m
                 ", [$earth, $lat, $lat, $lng])
            ->having('distance_m', '<=', $radiusMeters);
    }

    public function scopeOrderByDistance(Builder $q): Builder
    {
        return $q->orderBy('distance_m', 'asc');
    }

    public function plot()
    {
        return $this->belongsTo(Plot::class, 'plotID', 'id');
    }

    public function variety()
    {
        return $this->belongsTo(Variety::class, 'varietyID', 'id');
    }

    public function rf()
    {
        // return $this->belongsTo(RF::class); // chỉnh lại RF::class nếu cần
    }
    public function diseaseReports()
    {
        return $this->hasMany(DiseasePlant::class);
    }
    public function genTasks()
    {
        return $this->belongsToMany(GenTask::class, 'gen_task_plant', 'plantID', 'taskID');
    }
}
