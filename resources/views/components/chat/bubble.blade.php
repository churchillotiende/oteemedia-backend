@props(['message', 'time', 'initials', 'position' => 'right', 'name' => ''])

<div class="chat chat-{{ $position }} gap-2 d-flex w-100  align-items-end justify-content-{{ $position == 'right' ? 'end' : 'start' }}">
    @if (!empty($initials))
        <div class="chat-avatar d-flex align-items-end" style="margin-bottom: 13px;">
            <div class="rounded-pill bg-primary text-white d-flex justify-content-center align-items-center" style="width: 2.3rem; height: 2.3rem;">
                <span>{{ $initials }}</span>
            </div>
        </div>
    @endif
    <div class="chat-body flex-grow-1">
        <div class="chat-bubble">
            <div class="chat-content">
                @if (!empty($name))
                    <span class="chat-time">{{ $name }}</span>
                @endif
                <p>{{ $message }}</p>
                <span class="chat-time">{{ $time }}</span>
            </div>
            <div class="chat-action-btns">
                <ul>
                    <li>
                        <a href="#" class="share-msg" title="Share"><i class="fa-solid fa-share-nodes"></i></a>
                    </li>
                    <li>
                        <a href="#" class="edit-msg"><i class="fa-solid fa-pencil"></i></a>
                    </li>
                    <li>
                        <a href="#" class="del-msg"><i class="fa-regular fa-trash-can"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
