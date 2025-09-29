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
  # This is CustomerOrderInvoice Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOrderInvoice extends Model
{
    protected $table = "tbl_customer_order_invoices";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    
    public $timestamps = false;

    protected $guarded = ["id"];
}
