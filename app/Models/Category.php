<?php

namespace App\Models;

use Dom\XPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = ['name', 'parent_id', 'description', 'image','status', 'slug'];

    public function products(){

        return $this->hasMany(Product::class,'category_id','id');
    }

    public function parent(){

        return $this->belongsTo(Category::class,'parent_id','id')
        ->withDefault([
            'name' => '-'
        ]);
    }

    public function children(){

        return $this->hasMany(Category::class,'parent_id','id');
    }

    public function scopeActive(Builder $builder){

        $builder->where('status', 'active');
    }
 
    public function scopeFilter(Builder $builder,$filters){

        $builder->when($filters['name'] ?? false, function($builder,$value){
            $builder->where('categories.name', 'LIKE', "%{$value}%");
        });
        $builder->when($filters['status'] ?? false, function($builder,$value){
            $builder->where('categories.status', '=', $value);
        });
        //  if ($filters['name'] ?? false){
        //     $builder->where('name', 'LIKE', "%{$filters['name']}%");
        // }
        // if ($filters['status'] ?? false){
        //     $builder->where('status','=',$filters['status']);
        // }
    }
    public static function rules($id= 0){
        return [
            'name' => [
                'required','string','min:3','max:255',
                Rule::unique('categories','name')->ignore($id)
            ],
            'parent_id' => [
                'nullable','int', 'exists:categories,id'
            ],
            'image' =>[
                'nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'
            ],
            'status' => 'required|in:active,archived'
        ];
    }
}
