<?php
/*
##############################################################################
# SBT - Production and Manufacture Management
##############################################################################
# AUTHOR:        SparkBiz Tech
##############################################################################
# EMAIL:        info@thesparkbiz.com
##############################################################################
# COPYRIGHT:        RESERVED BY SparkBiz Tech
##############################################################################
# WEBSITE:        https://www.thesparkbiz.com
##############################################################################
# This is WhiteLabelSettings Model
##############################################################################
 */

namespace App;

use Illuminate\Database\Eloquent\Model;

class WhiteLabelSettings extends Model
{
    protected $table = "tbl_white_label_settings";

    public $timestamps = false;

    protected $guarded = ["id"];
}

