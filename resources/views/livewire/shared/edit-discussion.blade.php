<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $discussion->referenceable->title }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Discussion" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ url()->previous() }}" />
        </x-slot>
    </x-layouts.page-header>

    <div wire:poll.keep-alive.3s>
        <x-chat.base>
            @foreach ($messages as $day => $day_msgs)
                <x-chat.line date="{{ $day }}" />
                @foreach ($day_msgs as $msg)
                    {{-- <x-chat.bubble message="{{ $msg['message'] }}" time="{{ $msg['time'] }}" position="{{ $msg['position'] }}" initials="{{ $msg['initials'] }}"
                        name="{{ $msg['name'] }}" /> --}}
                    <x-chat.bubble :message="$msg['message']" :time="$msg['time']" :position="$msg['position']" :initials="$msg['initials']" :name="$msg['name']">
                        <div class="chat-actions">
                            <button wire:click="editMessage({{ $msg['uuid'] }})" class="btn btn-sm btn-primary">Edit</button>
                            <button wire:click="deleteMessage({{ $msg['uuid'] }})" class="btn btn-sm btn-danger">Delete</button>
                        </div>
                    </x-chat.bubble>
                @endforeach
            @endforeach
        </x-chat.base>
    </div>

</x-layouts.page>
