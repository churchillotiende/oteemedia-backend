<div class="chat-main-row position-relative border rounded p-0" style="height: 75vh;" {{ $attributes->except('class') }}>
    <div class="chat-main-wrapper">
        <div class="col-lg-9 message-view task-view">
            <div class="chat-window">
                <div class="chat-contents">
                    <div class="chat-content-wrap">
                        <div class="chat-wrap-inner">
                            <div class="chat-box">
                                <div class="chats">
                                    {{ $slot }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chat-footer">
                    <div class="message-bar">
                        <div class="message-inner">
                            <div class="message-area">
                                <div class="input-group">
                                    <textarea class="form-control" placeholder="Type message..." wire:model="message"></textarea>
                                    <button class="btn btn-custom" type="button" wire:click="submit">
                                        <i class="fa-solid fa-paper-plane"></i>
                                    </button>
                                </div>
                                @error('message')
                                    <div class="text-danger text-xs">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
