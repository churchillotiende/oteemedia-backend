@props(['thead', 'tbody', 'responsive' => 'true'])

<div class="{{ $responsive ? 'table-responsive' : '' }}"}>
    <table class="table mb-0">
        {{-- table-striped custom-table Commented out table-striped --}}
        <thead>
            <tr>
                {{ $thead }}
            </tr>
        </thead>
        <tbody>
            {{ $tbody }}
        </tbody>
    </table>
</div>
