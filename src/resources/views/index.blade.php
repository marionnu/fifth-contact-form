@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')

<div class="contact-form__content">
  <div class="contact-form__heading">
    <h2>Contact</h2>
  </div>
  <form action="{{ route('contacts.confirm') }}" method="post">
    @csrf

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">お名前</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <div class="form__names">
        <input type="text" name="last_name"  placeholder="例：山田" value="{{ old('last_name') }}">
        @error('last_name')  <p class="form__error">{{ $message }}</p> @enderror
        <input type="text" name="first_name" placeholder="例：太郎" value="{{ old('first_name') }}">
        @error('first_name') <p class="form__error">{{ $message }}</p> @enderror
      </div>
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">性別</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <div class="form__gender">
        <label>
        <input type="radio" name="gender" value="1" {{ old('gender', 1) == 1 ? 'checked' : '' }}>
        男性
        </label>
        <label>
        <input type="radio" name="gender" value="2" {{ old('gender') == 2 ? 'checked' : '' }}>
        女性
        </label>
        <label>
        <input type="radio" name="gender" value="3" {{ old('gender') == 3 ? 'checked' : '' }}>
        その他
        </label>
      </div>
      @error('gender') <p class="form__error">{{ $message }}</p> @enderror
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">メールアドレス</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <input type="email" name="email" value="{{ old('email') }}" placeholder="test@example.com">
      @error('email') <p class="form__error">{{ $message }}</p> @enderror
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">電話番号</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
  <div class="form__tel">
    <input type="text" name="tel1" maxlength="5" value="{{ old('tel1') }}" placeholder="080">
    <span class="form__tel-hyphen">-</span>
    <input type="text" name="tel2" maxlength="5" value="{{ old('tel2') }}" placeholder="1234">
    <span class="form__tel-hyphen">-</span>
    <input type="text" name="tel3" maxlength="5" value="{{ old('tel3') }}" placeholder="5678">
  </div>

  {{-- tel という仮のキーのエラーを1つだけ表示 --}}
  @error('tel')
    <p class="form__error">{{ $message }}</p>
  @enderror
</div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">住所</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <input type="text" name="address" value="{{ old('address') }}" placeholder="東京都渋谷区千駄ヶ谷1-2-3">
      @error('address') <p class="form__error">{{ $message }}</p> @enderror
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">建物名</span>
    </div>
    <div class="form__group-content">
      <input type="text" name="building" value="{{ old('building') }}" placeholder="例：千駄ヶ谷マンション101">
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">お問い合わせの種類</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <select name="category_id">
        <option value="" {{ old('category_id')==''?'selected':'' }}>選択してください</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" {{ old('category_id')==$c->id?'selected':'' }}>
            {{ $c->content }}
          </option>
        @endforeach
      </select>
      @error('category_id') <p class="form__error">{{ $message }}</p> @enderror
    </div>
  </div>

  <div class="form__group">
    <div class="form__group-title">
      <span class="form__label--item">お問い合わせ内容</span>
      <span class="form__label--required">※</span>
    </div>
    <div class="form__group-content">
      <textarea name="detail" placeholder="お問い合わせ内容をご記載ください">{{ old('detail') }}</textarea>
      @error('detail') <p class="form__error">{{ $message }}</p> @enderror
    </div>
  </div>

  <div class="form__submit">
    <button class="form__button-submit" type="submit">確認画面</button>
  </div>
</form>
</div>
@endsection
