<?php

namespace App\Http\Requests;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class InboxRequest extends FormRequest
{
    protected $redirectRoute = 'admin.index';

    private ?string $reference = null;

    protected function prepareForValidation(): void
    {
        if (!$this->has('ref')) {
            return;
        }
        $reference = $this->input('ref');
        $saved = $this->session()->get('inbox_filters', []);
        if (!is_string($reference) || !isset($saved[$reference])) {
            throw ValidationException::withMessages([
                'ref' => '検索条件の有効期限が切れました。もう一度絞り込んでください。',
            ])->redirectTo(route('admin.index'));
        }
        $this->reference = $reference;
        $this->replace($saved[$reference] + ['page' => $this->input('page')]);
    }

    public function linkParameters(): array
    {
        if (!$this->filters()) {
            return [];
        }
        if ($this->reference === null) {
            $saved = $this->session()->get('inbox_filters', []);
            $filters = $this->filters();
            $prior = array_search($filters, $saved, true);
            $this->reference = $prior !== false ? $prior : bin2hex(random_bytes(16));
            unset($saved[$this->reference]);
            $saved[$this->reference] = $filters;
            $this->session()->put('inbox_filters', array_slice($saved, -10, null, true));
        }

        return ['ref' => $this->reference];
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'],
            'gender' => ['nullable', 'integer', 'in:1,2,3'],
            'category' => ['bail', 'nullable', 'integer', 'exists:categories,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function filters(): array
    {
        return array_filter($this->safe()->except('page'), fn ($value) => $value !== null);
    }

    public function contacts(): Builder
    {
        $filters = $this->filters();
        $query = Contact::with('category')->latest()->orderByDesc('id');

        if (isset($filters['search'])) {
            foreach (preg_split('/[\s　]+/u', $filters['search'], -1, PREG_SPLIT_NO_EMPTY) as $part) {
                $pattern = '%'.strtr($part, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                $query->where(function (Builder $names) use ($pattern) {
                    $names->whereRaw("last_name LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("first_name LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("email LIKE ? ESCAPE '!'", [$pattern]);
                });
            }
        }
        if (isset($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }
        if (isset($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }
        if (isset($filters['date'])) {
            $start = Carbon::parse($filters['date'])->startOfDay();
            $query->where('created_at', '>=', $start)->where('created_at', '<', $start->copy()->addDay());
        }

        return $query;
    }
}
