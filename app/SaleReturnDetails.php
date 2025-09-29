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
  # This is SaleReturnDetails Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturnDetails extends Model
{
    protected $table = 'tbl_sale_return_details';
    public $timestamps = false;

    protected $guarded = ["id"];
}
