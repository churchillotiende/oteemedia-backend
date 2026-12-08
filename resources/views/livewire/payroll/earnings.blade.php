<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Earnings" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="#" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6"><select class="select floating">
                                        <option value="">New</option>
                                    </select></div>
                                <select class="select floating">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        {{-- <div class="form-group form-focus">
                                <div class="row">
                                    <div class="col-md-6"> <!-- Use col-md-12 to make them appear in the same column on all screen sizes -->
                                        <div class="col-md-3">
                                            <label for="month">Month</label>
                                        </div>
                                        <div class="col-md-3">
                                            <select id="month" class="select floating">
                                                <option value=""></option>
                                                <!-- Add other options here if needed -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6"> <!-- Use col-md-12 to make them appear in the same column on all screen sizes -->
                                        <div class="col-md-6">
                                            <label for="month">Earning Name</label>
                                        </div>
                                        <div class="col-md-6">
                                            <select id="month" class="select floating">
                                                <option value=""></option>
                                                <!-- Add other options here if needed -->
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Month</div>
                                <select class="select floating">
                                    <option value="">September</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Year</div>
                                <select class="select floating">
                                    <option value="">2023</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Earning Name</div>
                                <select class="select floating">
                                    <option value=""></option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Amount Based On</div>
                                <select class="select floating">
                                    <option value="">Fixed Amount</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus" style = "margin-bottom:12px">
                            <div class="row d-flex flex-nowrap">
                                <div class="col-md-6">Amount[or %]</div>
                                <div class="">
                                    <input class="form-control" style="width:100%;" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Tax Status</div>
                                <select class="select floating">
                                    <option value="">Taxable</option>

                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div style="padding-top: 10px;">
                                    <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

        </div>

    </div>
    </div>
    <!-- /Page Wrapper -->
    @section('script')
        <script>
            $("input:checkbox").on('click', function() {
                var $box = $(this);
                if ($box.is(":checked")) {
                    var group = "input:checkbox[class='" + $box.attr("class") + "']";
                    $(group).prop("checked", false);
                    $box.prop("checked", true);
                } else {
                    $box.prop("checked", false);
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                $('.select2s-hidden-accessible').select2({
                    closeOnSelect: false
                });
            });
        </script>

        <script>
            // select auto id and email
            $('#name').on('change', function() {
                $('#employee_id').val($(this).find(':selected').data('employee_id'));
                $('#email').val($(this).find(':selected').data('email'));
            });
        </script>
    @endsection
</x-layouts.page>
