<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Partner Region">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Partner Regions" href="{{ route('partner.regions') }}" />
            <x-nav.crumbs.active title="Edit Partner Region" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner.regions') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="col-md-6">
                <div>
                    <x-form.input label="Sub-region Node" placeholder="Sub-region node name" wire:model="node" />
                </div>

                <div style="padding-top: 20px">
                    <x-form.select label="Country" wire:model="country">
                        <x-slot:slot>
                            <option>-- Add Country --</option>
                            @foreach ($countries as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                    {{-- <x-form.select wire:model="country" name="country">
              <option>-- Add Country --</option>
              @foreach ($countries as $item)
              <option value="{{ $item->id }}">{{ $item->name }}</option>
              @endforeach
            </x-form.select> --}}

                </div>

            </div>
            <div style="padding-top: 10px;">
                <x-action.button text="Update" type="submit" />
            </div>
        </div>
    </form>

    <div style="padding-top: 40px">
        <div style="padding-bottom: 20px">
            <x-layouts.card-title title="Sub Regional Nodes List" />
        </div>

        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Created At</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($subRegionNode->countries as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    {{-- <x-action.button wire:click="confirmDelete({{ $item->id }})" text="Remove" icon="fa-regular fa-trash-can m-r-5" data-bs-toggle="modal"
                                        data-bs-target="#removeCountry" /> --}}
                                    <a class="dropdown-item" href="#" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal"
                                        data-bs-target="#removeCountry"><i class="fa-regular fa-trash-can m-r-5"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot>

        </x-data.table>
    </div>

    <x-layouts.modal id="removeCountry" title="Are you sure you want to remove the country?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Remove" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
