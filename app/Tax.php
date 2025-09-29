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
  # This is Tax Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $table = "tbl_taxes";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id','tax_id','tax','tax_rate','del_status'
    ];
}
