<?php
// app/Models/NGRwkStandard.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class NGRwkStandard extends Model
{
    protected $table = 'stdngrwk_tbl';

    protected $fillable = [
        'std_flg',
        'itm_grp',
        'std_val',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'std_val' => 'decimal:6',
    ];

    protected static function booted(): void
    {
        // Audit columns — fires for the modal form AND for inline grid edits
        static::creating(function (NGRwkStandard $model) {
            $user = auth()->user()?->name;
            $model->created_by = $user;
            $model->updated_by = $user;
        });

        static::updating(function (NGRwkStandard $model) {
            $model->updated_by = auth()->user()?->name;
        });
    }

    /**
     * Combo box source: SELECT DISTINCT itm_grp FROM itmgrp_tbl
     */
    public static function itemGroupOptions(): array
    {
        return DB::table('itmgrp_tbl')
            ->select('itm_grp')
            ->distinct()
            ->orderBy('itm_grp')
            ->pluck('itm_grp', 'itm_grp')
            ->toArray();
    }

    /**
     * Standard flag options — adjust to your actual flag values.
     */
    public static function flagOptions(): array
    {
        return [
            'NG'  => 'NG',
            'RWK' => 'RWK',
        ];
    }
}