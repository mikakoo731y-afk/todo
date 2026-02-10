<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest; 
use App\Models\Todo;
use App\Models\Category;
use Illuminate\Http\Request;


class TodoController extends Controller
{
    public function index()
    {
        // $todos = Todo::all();
        // return view('index', compact('todos'));

        // 修正：Todoと一緒にカテゴリ情報も取得し、カテゴリ一覧もViewに渡す
        $todos = Todo::with('category')->get();
        $categories = Category::all();
        
        return view('index', compact('todos', 'categories'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required',
        ], [
            'keyword.required' => '検索キーワードを入力してください',
        ]);

        $todos = Todo::with('category')->categorySearch($request->category_id)->keywordSearch($request->keyword)->get();
        $categories = Category::all();

        return view('index', compact('todos', 'categories'));
    }


    // ③ 追加ボタンを押した時
    public function store(TodoRequest $request)
    {
        // $todo = $request->only(['content']);
         // 修正：category_id も保存対象に含める
        $todo = $request->only(['category_id', 'content']);
        Todo::create($todo);
        // メッセージをセットしてリダイレクト
        return redirect('/')->with('message', 'Todoを作成しました');
    }

    // ④ 更新ボタンを押した時
    public function update(TodoRequest $request)
    {
        $todo = $request->only(['content']);
        Todo::find($request->id)->update($todo);
        // メッセージをセットしてリダイレクト
        return redirect('/')->with('message', 'Todoを更新しました');
    }

    // ⑤ 削除ボタンを押した時
    public function destroy(Request $request)
    {
        Todo::find($request->id)->delete();
        // メッセージをセットしてリダイレクト
        return redirect('/')->with('message', 'Todoを削除しました');
    }

    
}
