<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use App\Models\Category;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Controllers\Controller;

class AdminContactController extends Controller
{

    public function index(Request $request)
{
    $filters = $request->only(['q','gender','category','date']);

    $contacts = Contact::with('category')
        // ① キーワード（名前 or メール）
        ->when($filters['q'] ?? null, function ($q) use ($filters) {
            $kw = trim($filters['q']);
            $q->where(function ($qq) use ($kw) {
                $qq->where('last_name', 'like', "%{$kw}%")
                   ->orWhere('first_name', 'like', "%{$kw}%")
                   ->orWhereRaw("concat(last_name, ' ', first_name) like ?", ["%{$kw}%"])
                   ->orWhere('email', 'like', "%{$kw}%");
            });
        })
        // ② 性別
        ->when(($filters['gender'] ?? '') !== '' && ($filters['gender'] ?? '') !== 'all', function ($q) use ($filters) {
            $q->where('gender', $filters['gender']);
        })
        // ③ カテゴリ
        ->when($filters['category'] ?? null, fn($q) => $q->where('category_id', $filters['category']))
        // ④ 日付（作成日のみ一致）
        ->when($filters['date'] ?? null, function ($q) use ($filters) {
            $q->whereDate('created_at', $filters['date']);
        })
        // ⑤ ページネーションは番号付き（7件/ページ）
        ->orderByDesc('id')
        ->paginate(7)
        ->withQueryString();

    $categories = Category::orderBy('id')->get();

    return view('auth.admin', compact('contacts','categories'))
        ->with('filters', $filters);
}

    public function export(Request $request): StreamedResponse
{
    $q = Contact::with('category');

    if ($request->filled('q')) {
        $kw = '%' . $request->q . '%';
        $q->where(function ($sub) use ($kw) {
            $sub->where('last_name', 'like', $kw)
                ->orWhere('first_name', 'like', $kw)
                ->orWhere('email', 'like', $kw);
        });
    }
    if ($request->filled('gender') && $request->gender !== 'all') {
        $q->where('gender', $request->gender);
    }
    if ($request->filled('category')) {
        $q->where('category_id', $request->category);
    }
    if ($request->filled('date')) {
        $q->whereDate('created_at', $request->date);
    }

    $contacts = $q->orderByDesc('created_at')->get();

    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename=contacts.csv',
    ];

    return response()->streamDownload(function () use ($contacts) {
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM

        fputcsv($out, ['お名前','性別','メールアドレス','電話番号','住所','建物名','お問い合わせの種類','お問い合わせ内容','作成日']);

        foreach ($contacts as $c) {
            $gender   = ['1'=>'男性','2'=>'女性','3'=>'その他'][$c->gender] ?? '';
            $tel = $c->tel;
    if (preg_match('/^0\d{9,10}$/', $tel)) { // 0から始まり数字のみ
        $tel = preg_replace('/^0(\d{1,4})(\d{1,4})(\d{4})$/', '0$1-$2-$3', $tel);
    }
            $excelTel = '="' . $c->tel . '"';   // ← 文字列として固定

            fputcsv($out, [
                "{$c->last_name} {$c->first_name}",
                $gender,
                $c->email,
                $excelTel,                     // ← ここを使う
                $c->address,
                $c->building,
                optional($c->category)->content,
                $c->detail,
                optional($c->created_at)->format('Y-m-d'),
            ]);
        }
        fclose($out);
    }, 'contacts.csv', $headers);
}

    private function streamCsv($rows): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=SJIS-win',
            'Content-Disposition' => 'attachment; filename="contacts.csv"',
        ];

        return response()->stream(function() use ($rows) {
            $out = fopen('php://output', 'w');
            // 先頭行
            fputcsv($out, ['お名前','性別','メール','電話','住所','建物名','お問い合わせの種類','お問い合わせ内容','作成日']);

            foreach ($contacts as $c) {
    $gender = ['1'=>'男性','2'=>'女性','3'=>'その他'][$c->gender] ?? '';

    // ここを追加：Excelで文字列扱いにする
    $excelTel = '="' . $c->tel . '"';   // ハイフンあり/なしどちらでもOK

    fputcsv($out, [
        "{$c->last_name} {$c->first_name}",
        $gender,
        $c->email,
        $excelTel,                      // ← これを出力
        $c->address,
        $c->building,
        optional($c->category)->content,
        $c->detail,
        optional($c->created_at)->format('Y-m-d'),
    ]);
}
            fclose($out);
        }, 200, $headers);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return back()->with('success','削除しました');
    }
}
