<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index', ['categories' => Category::orderBy('id')->get(), 'draft' => []]);
    }

    public function edit(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('draft.data')) {
            return redirect()->route('contact.index');
        }

        return view('contact.index', [
            'categories' => Category::orderBy('id')->get(),
            'draft' => $request->session()->get('draft.data'),
        ]);
    }

    public function confirm(ContactRequest $request): View
    {
        $data = $request->validated();
        $token = Str::random(48);
        $request->session()->put('draft', compact('data', 'token'));

        return view('contact.confirm', [
            'data' => $data, 'token' => $token,
            'category' => Category::findOrFail($data['category_id']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $draft = $request->session()->get('draft');
        $token = $request->input('confirmation');
        if (!$draft || !is_string($token) || !hash_equals($draft['token'], $token)) {
            return redirect()->route('contact.index')->withErrors([
                'draft' => '確認画面の有効期限が切れました。内容を入力し直してください。',
            ]);
        }

        if (!Category::whereKey($draft['data']['category_id'])->exists()) {
            return redirect()->route('contact.index')->withInput($draft['data'])
                ->withErrors(['category_id' => 'お問い合わせの種類を選び直してください。']);
        }

        Contact::firstOrCreate(['submission_key' => hash('sha256', $token)], $draft['data']);
        $request->session()->forget('draft');

        return redirect()->route('contact.thanks')->with('submitted', true);
    }

    public function thanks(Request $request): View|RedirectResponse
    {
        return $request->session()->has('submitted')
            ? view('contact.thanks')
            : redirect()->route('contact.index');
    }
}
