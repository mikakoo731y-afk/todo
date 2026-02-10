<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Todo List</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
  @yield('css')
</head>

<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/">
        TODO
      </a>
      {{-- 右側にリンクを追加 --}}
    <nav>
      <ul class="header-nav">
        <li class="header-nav__item">
          <a class="header-nav__link" href="/categories">Category</a>
        </li>
      </ul>
    </nav>
    </div>
  </header>

  {{-- 成功メッセージをヘッダーの直後に配置（隙間をなくすためmainの外へ） --}}
  @if (session('message'))
  <div class="alert__success">
    {{ session('message') }}
  </div>
  @endif

  {{-- バリデーションエラーメッセージ（赤色） --}}
  <!-- @error('content')
  <div class="alert__danger">{{ $message }}</div>
  @endif -->
  @if ($errors->any())
  <div class="alert__danger">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
 

  <main>
    @yield('content')
  </main>
</body>

</html>
