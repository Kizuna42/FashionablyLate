<?php

namespace App\Http\Controllers;

use App\Http\Requests\InboxRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function search(InboxRequest $request): RedirectResponse
    {
        return to_route('admin.search', $request->linkParameters());
    }

    public function index(InboxRequest $request): View
    {
        $links = $request->linkParameters();

        return view('admin.index', [
            'categories' => Category::orderBy('id')->get(),
            'filters' => $request->filters(),
            'links' => $links,
            'contacts' => $request->contacts()->paginate(7)->appends($links),
        ]);
    }

    public function show(InboxRequest $request, Contact $contact): View
    {
        return view('admin.detail', ['contact' => $contact->load('category'), 'back' => $request->linkParameters() + $request->safe()->only('page')]);
    }

    public function export(InboxRequest $request): StreamedResponse
    {
        // A new row must not shift contacts across page boundaries.
        $query = $request->contacts()->reorder();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['受付日時', '姓', '名', '性別', 'メールアドレス', '電話番号', '住所', '建物名', '種類', '内容'], ',', '"', '');
            foreach ($query->lazyByIdDesc(250) as $contact) {
                $cells = [
                    $contact->created_at?->format('Y-m-d H:i'), $contact->last_name, $contact->first_name,
                    Contact::GENDERS[$contact->gender] ?? '未設定', $contact->email, $contact->tel,
                    $contact->address, $contact->building, $contact->category?->content, $contact->detail,
                ];
                fputcsv($out, array_map(self::escapeCell(...), $cells), ',', '"', '');
            }
            fclose($out);
        }, 'contacts-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private static function escapeCell(?string $value): string
    {
        $value ??= '';

        return preg_match('/^(?:[\t\r\n]|[\p{Z}\p{C}]*[=+@\x2d＝＋＠－])/u', $value)
            ? "'".$value
            : $value;
    }
}
