@extends('auth.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<a id="close"></a>

<h1>Admin</h1>
<form method="GET" action="{{ route('admin.home') }}" class="searchbar">
  <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="お名前やメールアドレスを入力してください">
  <select name="gender">
    @php $g = $filters['gender'] ?? ''; @endphp
    <option value=""    {{ $g==='' ? 'selected':'' }}>性別</option>
    <option value="all" {{ $g==='all' ? 'selected':'' }}>全て</option>
    <option value="1"   {{ $g==='1' ? 'selected':'' }}>男性</option>
    <option value="2"   {{ $g==='2' ? 'selected':'' }}>女性</option>
    <option value="3"   {{ $g==='3' ? 'selected':'' }}>その他</option>
  </select>

  <select name="category">
    <option value="">お問い合わせの種類</option>
    @foreach($categories as $c)
      <option value="{{ $c->id }}" {{ ($filters['category'] ?? '')==$c->id ? 'selected':'' }}>
        {{ $c->content }}
      </option>
    @endforeach
  </select>

  <input type="date" name="date" value="{{ $filters['date'] ?? '' }}">

  <button type="submit">検索</button>
  <a href="{{ route('admin.home') }}">リセット</a>
  <a href="{{ route('admin.export', request()->query()) }}">エクスポート</a>
</form>

<table class="admin-table">
  <thead>
    <tr>
      <th>お名前</th><th>性別</th><th>メールアドレス</th><th>お問い合わせの種類</th><th></th>
    </tr>
  </thead>
  <tbody>
    @foreach($contacts as $c)
      @php $gender = ['1'=>'男性','2'=>'女性','3'=>'その他'][$c->gender] ?? ''; @endphp
      <tr>
        <td>{{ $c->last_name }} {{ $c->first_name }}</td>
        <td>{{ $gender }}</td>
        <td>{{ $c->email }}</td>
        <td>{{ optional($c->category)->content }}</td>
        <td>
          <a class="btn" href="#detail-{{ $c->id }}">詳細</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<div class="pager">
  {{ $contacts->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
    <div class="logout__link">
    <a class="logout__button-submit" href="/login">logout</a>
  </div>
<div id="close"></div>

@foreach($contacts as $c)
  @php $gender = ['1'=>'男性','2'=>'女性','3'=>'その他'][$c->gender] ?? ''; @endphp
  <div id="detail-{{ $c->id }}" class="modal">
    <div class="modal__body">
      <a href="#close" class="modal__close">×</a>

      <table class="confirm-table__inner">
        <tr><th>お名前</th><td>{{ $c->last_name }} {{ $c->first_name }}</td></tr>
        <tr><th>性別</th><td>{{ $gender }}</td></tr>
        <tr><th>メールアドレス</th><td>{{ $c->email }}</td></tr>
        <tr><th>電話番号</th><td>{{ $c->tel }}</td></tr>
        <tr><th>住所</th><td>{{ $c->address }}</td></tr>
        <tr><th>建物名</th><td>{{ $c->building }}</td></tr>
        <tr><th>お問い合わせの種類</th><td>{{ optional($c->category)->content }}</td></tr>
        <tr><th>お問い合わせ内容</th><td>{!! nl2br(e($c->content ?? $c->detail)) !!}</td></tr>
      </table>

      <form method="POST" action="{{ route('admin.destroy', $c) }}" style="margin-top:16px">
        @csrf @method('DELETE')
        <button type="submit" class="danger">削除</button>
      </form>
    </div>
  </div>
@endforeach
@endsection
