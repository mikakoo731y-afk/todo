@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
@endsection

@section('content')
<div class="category__content">
  <div class="category__card">
    {{-- カテゴリ作成フォーム --}}
    <form class="create-form" action="/categories" method="post">
      @csrf
      <div class="create-form__item">
        <input class="create-form__item-input" type="text" name="name" value="{{ old('name') }}" placeholder="カテゴリ名を入力">
      </div>
      <div class="create-form__button">
        <button class="create-form__button-submit" type="submit">作成</button>
      </div>
    </form>

    {{-- カテゴリ一覧テーブル --}}
    <div class="category-table">
      <table class="category-table__inner">
        <tr class="category-table__row">
          <th class="category-table__header">category</th>
        </tr>
        @foreach ($categories as $category)
        <tr class="category-table__row">
          <td class="category-table__item">
            <form class="update-form" action="/categories/update" method="post">
              @method('PATCH')
              @csrf
              <input class="update-form__item-input" type="text" name="name" value="{{ $category->name }}">
              <input type="hidden" name="id" value="{{ $category->id }}">
          </td>
          <td class="category-table__item">
              <button class="update-form__button-submit" type="submit">更新</button>
            </form>
          </td>
          <td class="category-table__item">
            <form class="delete-form" action="/categories/delete" method="post">
              @method('DELETE')
              @csrf
              <input type="hidden" name="id" value="{{ $category->id }}">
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