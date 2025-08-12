<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{

public function index()
{
    $categories = Category::all();
    return view('index', compact('categories'));
}


public function confirm(ContactRequest $request)
{
    $inputs = $request->all();

    // 電話（表示用）
    $inputs['tel'] = ($inputs['tel1'] ?? '') . '-' . ($inputs['tel2'] ?? '') . '-' . ($inputs['tel3'] ?? '');

    // カテゴリ名の補完（今のままでOK）
    $inputs['category_name'] =
        optional(Category::find($inputs['category_id']))->name
        ?? optional(Category::find($inputs['category_id']))->content
        ?? '';

    return view('confirm', ['inputs' => $inputs, 'contact' => $inputs]);
}

public function store(ContactRequest $request)
{
    $tel = $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3;
    Contact::create([
  'last_name'   => $request->last_name,
  'first_name'  => $request->first_name,
  'gender'      => $request->gender,
  'email'       => $request->email,
  'tel'         => $request->tel ?? $tel,   // tel が来ていればそれ、無ければ結合したもの,
  'address'     => $request->address,
  'building'    => $request->building,
  'category_id' => $request->category_id,
  'detail'     => $request->detail ?? $request->content,
]);
    return redirect()->route('thanks');
}

public function back(Request $request)
{
    // 入力値を old() に積んで、元の入力画面（/）へ戻す
    return redirect()->route('contacts.index')->withInput($request->except('_token'));
}
}


