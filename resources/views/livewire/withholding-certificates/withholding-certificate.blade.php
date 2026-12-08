<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Withholding Certificates">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Withholding Certificates" />
        </x-slot>
        <x-slot:actions>
            @can('withholding_certificates.create')
                <x-action.create-link href="{{ route('withholding-certificate.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Certificate No</th>
                <th>Client</th>
                <th>Invoice</th>
                <th>Certificate Serial</th>
                <th>Amount</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($withholdingCertificates as $withholdingCertificate)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $withholdingCertificate->reference_number }}</td>
                        <td>{{ $withholdingCertificate->client?->name }}</td>
                        <td>{{ $withholdingCertificate->invoice?->reference_number }}</td>
                        <td>{{ $withholdingCertificate->certificate_serial_no }}</td>
                        <td>{{ numberFormat($withholdingCertificate->amount_withheld) }}</td>
                        <td>{{ $withholdingCertificate->certificate_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('withholding_certificates.update')
                                        <a class="dropdown-item" href="{{ route('withholding-certificate.edit', $withholdingCertificate->id) }}"><i
                                                class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('withholding_certificates.view')
                                        <a class="dropdown-item" href="{{ route('withholding-certificate.view', $withholdingCertificate->id) }}"><i class="fa-solid fa-eye m-r-5"></i>
                                            View</a>
                                    @endcan
                                    @can('withholding_certificates.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $withholdingCertificate->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteWithholdingCertificate"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan

                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            No Withholding Certificates were found.
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $withholdingCertificates->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteWithholdingCertificate" title="Are you sure you want to delete the withholding certificate?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
