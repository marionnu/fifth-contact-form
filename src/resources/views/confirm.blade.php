@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<div class="confirm__content">
  <div class="confirm__heading"><h2>Confirm</h2></div>

  @php
    // 表示用の整形
    $g = $inputs['gender'] ?? null;                   // 1,2,3 を想定
    $genderLabel = ['1'=>'男性','2'=>'女性','3'=>'その他'][$g] ?? '';
    $tel = ($inputs['tel1'] ?? '').'-'.($inputs['tel2'] ?? '').'-'.($inputs['tel3'] ?? '');
    // カテゴリ名は controller 側で $inputs['category_name'] を入れているならそちらを優先
    $categoryText = $inputs['category_name'] ?? ($inputs['category_id'] ?? '');
    $contentText = $inputs['detail'] ?? ($inputs['content'] ?? '');
  @endphp

  <div class="confirm-table">
    <table class="confirm-table__inner">
      <tr class="confirm-table__row">
        <th class="confirm-table__header">お名前</th>
        <td class="confirm-table__text">
          {{ $inputs['last_name'] ?? '' }}　{{ $inputs['first_name'] ?? '' }}
        </td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">性別</th>
        <td class="confirm-table__text">{{ $genderLabel }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">メールアドレス</th>
        <td class="confirm-table__text">{{ $inputs['email'] ?? '' }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">電話番号</th>
        <td class="confirm-table__text">{{ $inputs['tel'] ?? '' }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">住所</th>
        <td class="confirm-table__text">{{ $inputs['address'] ?? '' }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">建物名</th>
        <td class="confirm-table__text">{{ $inputs['building'] ?? '' }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">お問い合わせの種類</th>
        <td class="confirm-table__text">{{ $inputs['category_name'] }}</td>
      </tr>
      <tr class="confirm-table__row">
        <th class="confirm-table__header">お問い合わせ内容</th>
        <td class="confirm-table__text">{!! nl2br(e($contentText)) !!}</td>
      </tr>
    </table>
  </div>

  <form method="POST" action="{{ route('contacts.store') }}">
  @csrf
  @foreach($inputs as $k => $v)
    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
  @endforeach
  <button type="submit">送信</button>
</form>
<form method="post" action="{{ route('contacts.back') }}">
  @foreach($inputs as $k => $v)
    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
  @endforeach
  <button type="submit">修正</button>
</form>
</div>
@endsection
