<?php
/*
  ##############################################################################
  # SBT - Production and Manufacture Management
  ##############################################################################
  # AUTHOR:		SparkBiz Tech
  ##############################################################################
  # EMAIL:		info@thesparkbiz.com
  ##############################################################################
  # COPYRIGHT:		RESERVED BY SparkBiz Tech
  ##############################################################################
  # WEBSITE:		https://www.thesparkbiz.com
  ##############################################################################
  # This is ProductionScheduling Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionScheduling extends Model
{
    use HasFactory;

    protected $table = 'tbl_production_scheduling';

    /**
     * Relationship with Manufacture Stage
     */
    public function stage()
    {
        return $this->belongsTo('App\Mstages', 'production_stage_id');
    }
}
