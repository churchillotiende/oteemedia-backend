<div wire:ignore> <!-- Prevents rerenders when uploads happen -->
    <label div="text-capitalize w-100">{{ $label }}</label>
    <div class="p-2 border rounded">
        <input id="{{ $trixId }}" type="hidden" name="content" value="{{ $value }}" />
        <trix-editor input="{{ $trixId }}"
            x-on:trix-blur="() => {
            const value = document.getElementById('{{ $trixId }}').getAttribute('value');
            $wire.value = value;
            $dispatch('updated', value);
        }"
            x-on:trix-file-accept="() => {
            const mimeTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if(! mimeTypes.includes($event.file.type)) {
                console.log('Cancelling');
                $event.preventDefault();
            }
        }"
            x-on:trix-attachment-add="() => {
              const attachment = $event.attachment;
              $wire.upload(
                  'photos',
                  attachment.file,
                  (uploadedUrl) => { // onSuccess
                       const trixUploadCompletedEvent = `trix-upload-completed:${btoa(uploadedUrl)}`;
                       const trixUploadCompletedListener = (e) => {
                            attachment.setAttributes(e.detail);
                            window.removeEventListener(trixUploadCompletedEvent, trixUploadCompletedListener);
                       }
                       window.addEventListener(trixUploadCompletedEvent, trixUploadCompletedListener);

                       $wire.completeUpload(uploadedUrl, trixUploadCompletedEvent);
                  },
                  () => {}, // onError
                  (e) => { // onProgress
                       $event.attachment.setUploadProgress(e.detail.progress);
                  },
                  () => {} // onCancelled
              );

        }"
            x-on:trix-attachment-remove="() => {
             $wire.removeFile($event.attachment.attachment.previewURL);
        }"></trix-editor>
    </div>

</div>
