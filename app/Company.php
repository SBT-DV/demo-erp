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
  # This is Company Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = "tbl_companies";
    public $timestamps = false;

    protected $guarded = ["id"];
}
