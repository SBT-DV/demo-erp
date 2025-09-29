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
  # This is PaymentSettings Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentSettings extends Model
{
    protected $table = "tbl_payment_settings";

    protected $fillable = [
        'status', 'method', 'type', 'client_id', 'secret_key', 'created_by', 'updated_by',
    ];
}
