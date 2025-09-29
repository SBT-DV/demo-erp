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
  # This is Expense Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = "tbl_expenses";
    
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    
    public $timestamps = false;

    protected $guarded = ["id"];

    /**
     * Expense Category Relationship
     */
    public function expenseCategory($value='')
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id', 'id');
    }
    /**
     * Responsible By User
     */
    public function responsibleBy($value='')
    {
        return $this->belongsTo(User::class, 'employee_id', 'id');
    }
    /**
     * Scope for Single Date
     */
    public function scopeSingleDate($query, $date)
    {
        if($date && $date != '')
        {
            return $query->whereDate('date', $date);
        }
    }
}
