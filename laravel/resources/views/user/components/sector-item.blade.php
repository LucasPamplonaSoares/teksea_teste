<li>
    <a href="{{ route('setor', $sector->id) }}">
        <i data-feather="folder"></i>
        <span> {{ $sector->name }} </span>
    </a>

    @if($sector->children->count())
        <ul class="ms-3">
            @foreach($sector->children as $child)
                @include('user.components.sector-item', ['sector' => $child])
            @endforeach
        </ul>
    @endif
</li>
