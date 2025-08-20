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

    $inputs['tel'] = ($inputs['tel1'] ?? '') . '-' . ($inputs['tel2'] ?? '') . '-' . ($inputs['tel3'] ?? '');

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
  'tel'         => $request->tel ?? $tel,
  'address'     => $request->address,
  'building'    => $request->building,
  'category_id' => $request->category_id,
  'detail'     => $request->detail ?? $request->content,
]);
    return redirect()->route('thanks');
}

public function back(Request $request)
{
    return redirect()->route('contacts.index')->withInput($request->except('_token'));
}
}


