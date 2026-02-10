<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;
    
    // category_id,contentの保存を許可
    protected $fillable = ['category_id','content']; 

    // ★リレーションの設定：Todoはひとつのカテゴリに属する
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // カテゴリ検索
    public function scopeCategorySearch($query, $category_id)
    {
        if (!empty($category_id)) {
            $query->where('category_id', $category_id);
        }
        return $query; // ★これを忘れると検索しない時にエラーになります
    }

    // キーワード検索
    public function scopeKeywordSearch($query, $keyword)
    {
        if (!empty($keyword)) {
            $query->where('content', 'like', '%' . $keyword . '%');
        }
        return $query;
    }

}