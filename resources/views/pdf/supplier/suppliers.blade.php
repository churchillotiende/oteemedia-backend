<x-pdf.app title="Suppliers">
    <div class="flex justify-start">
        <div>
            <h3 class="text-xl font-bold">Suppliers</h3>
        </div>
    </div>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="" :border="true" />
                <x-pdf.data.th text="Name" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Email" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Phone" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Opening Balance" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Country" class="text-right" :wrap="true" :border="true" />
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $d)
                <x-pdf.data.tr>
                    <x-pdf.data.td text="{{ $d['name'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $d['email'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $d['phone'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $d['country'] }}" class="text-right" :border="1" />
                </x-pdf.data.tr>
            @endforeach
        </tbody>
    </table>
</x-pdf.app>
