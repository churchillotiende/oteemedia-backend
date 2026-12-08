<?php

namespace App\Livewire\Shared;

use App\Models\Shared\Discussion;
use App\Models\Shared\DiscussionMessage;
use Livewire\Component;

class EditDiscussion extends Component
{
    public ?Discussion $discussion;

    public ?string $message;

    public ?array $messages;

    public $rules = [
        'message' => 'required',
    ];

    public function mount(Discussion $discussion)
    {
        $discussion->load('messages.user', 'referenceable');
        $this->discussion = $discussion;

        $this->refreshMessages();
    }

    public function render()
    {
        $this->refreshMessages();

        return view('livewire.shared.edit-discussion');
    }

    public function refreshMessages(): void
    {
        $this->discussion->refresh();
        $this->messages = [];
        /** @var \App\Models\Shared\DiscussionMessage $message * */
        foreach ($this->discussion->messages as $message) {
            $key = $message->created_at->format('F jS, Y');
            $this->messages[$key] = array_key_exists($key, $this->messages)
                ? $this->messages[$key]
                : [];

            $this->messages[$key][] = [
                'uuid' => (string) \Str::uuid(),
                'message' => $message->message,
                'position' => $message->is_current_user ? 'right' : 'left',
                'time' => $message->created_at->format('H:i'),
                'initials' => $message->is_current_user
                    ? ''
                    : strtoupper("{$message->user->first_name[0]}{$message->user->surname[0]}"),
                'name' => $message->is_current_user ? '' : $message->user->name,
            ];
        }
    }

    public function submit(): void
    {
        $this->validate();

        DiscussionMessage::create([
            'discussion_id' => $this->discussion->id,
            'message' => $this->message,
        ]);

        $this->message = '';

        $this->refreshMessages();
    }
}
