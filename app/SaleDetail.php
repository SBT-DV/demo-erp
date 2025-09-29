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
  # This is SaleDetail Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $table = 'tbl_sale_details';
    protected $primaryKey = 'id';
    public $timestamps = true;

    /**
     * Relation with Finished Product
     */
    public function product()
    {
        return $this->belongsTo('App\FinishedProduct', 'product_id');
    }
    /**
     * Relation with Sale
     */
    public function sale()
    {
        return $this->belongsTo('App\Sales', 'sale_id');
    }
}
