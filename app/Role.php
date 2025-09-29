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
  # This is Role Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'tbl_roles';

    /**
     * Append extra field
     */
    protected $appends = array('menu_ids','activity_ids');

    /**
     * Get menu ids
     */
    public function getMenuIdsAttribute() {
        return RolePermission::where('role_id',$this->id)->pluck('menu_id')->toArray();
    }

    /**
     * Get menu ids
     */
    public function getActivityIdsAttribute() {
        return RolePermission::where('role_id',$this->id)->pluck('activity_id')->toArray();
    }
}
