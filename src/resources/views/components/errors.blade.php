@if($errors->any())
    <div class="errors" tabindex="-1" role="alert" data-errors>
        <strong>入力内容を確認してください</strong>
        <ul>
            @foreach($errors->messages() as $field => $messages)
                <li>
                    @if($field === 'draft'){{ $messages[0] }}
                    @else<a href="#{{ $field }}">{{ $messages[0] }}</a>@endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
