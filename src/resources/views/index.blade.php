@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="todo__content">
  <div class="todo__title">
      <h2>新規作成</h2>
    </div>
  <div class="todo__card">
    {{-- ①③ Todo作成フォーム（中央寄せ） --}}
    <form class="create-form" action="/todos" method="post">
      @csrf
      <div class="create-form__item"> 
        <input class="create-form__item-input" type="text" name="content" value="{{ old('content') }}" placeholder="Todoを入力">

       {{-- カテゴリ選択ボックスを追加 --}}
        <select class="create-form__item-select" name="category_id">
          <option value="" disabled selected>カテゴリ</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      
      <div class="create-form__button">
        <button class="create-form__button-submit" type="submit">作成</button>
      </div>


    </form>

     {{-- ④⑤⑥ 検索フォーム --}}
    <form class="search-form" action="/todos/search" method="get">
      @csrf
      <div class="search-form__item">
        {{-- ④ Todo検索入力欄 --}}
        <input class="search-form__item-input" type="text" name="keyword" value="{{ old('keyword') }}" placeholder="Todoを検索">
        
        {{-- ⑤ カテゴリ検索入力欄 --}}
        <select class="search-form__item-select" name="category_id">
          <option value="" disabled selected>カテゴリ</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="search-form__button">
        <button class="search-form__button-submit" type="submit">検索</button>
      </div>
    </form>

    {{-- Todo一覧テーブル --}}
    <div class="todo-table">
      <table class="todo-table__inner">
        <tr class="todo-table__row">
          <th class="todo-table__header">Todo</th>
           {{-- カテゴリの見出しを追加 --}}
          <th class="todo-table__header">カテゴリ</th>
          <th class="todo-table__header">更新</th>
          <th class="todo-table__header">削除</th>
        </tr>

        @foreach ($todos as $todo)
        <tr class="todo-table__row">
          <td class="todo-table__item">
            <form class="update-form" action="/todos/update" method="post">
              @method('PATCH')
              @csrf
              <input class="update-form__item-input" type="text" name="content" value="{{ $todo->content }}">
              <input type="hidden" name="id" value="{{ $todo->id }}">
          </td>
          <td class="todo-table__item">
            <span class="todo-table__category">{{ $todo->category->name }}</span>
            </td>
          <td class="todo-table__item">


              <button class="update-form__button-submit" type="submit">更新</button>
            </form>
          </td>
          <td class="todo-table__item">
            <form class="delete-form" action="/todos/delete" method="post">
              @method('DELETE')
              @csrf
              <input type="hidden" name="id" value="{{ $todo->id }}">
              <button class="delete-form__button-submit" type="submit">削除</button>
            </form>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection
