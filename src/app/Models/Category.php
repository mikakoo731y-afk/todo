<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // nameを保存できるように設定
    protected $fillable = ['name'];

    /**
     * リレーションの設定：カテゴリはたくさんのTodoを持っている
     */
    public function todos()
    {
        return $this->hasMany(Todo::class);
    }
}
