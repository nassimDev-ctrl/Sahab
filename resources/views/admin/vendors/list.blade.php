@extends('admin.empty')

@section('content')
    <div class="app-main flex-column flex-row-fluid " id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            @include('admin.components.page-title-component', [
                'title' => __('translate.vendors'),
                'item' => __('translate.home'),
            ])
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-fluid">
                    <!--begin::universitys-->
                    <div class="card card-flush" style="padding: 50px; margin: 10px">
                        <!--begin::Card header-->
                        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                                    <input type="text" data-vendor-filter="search"
                                        class="form-control form-control-solid w-250px ps-12" placeholder="@lang('translate.search') @lang('translate.vendors')" />
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">


                                <div class="w-100 mw-150px">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('translate.status')" data-vendor-filter="status">
                                        <option></option>
                                        <option value="all">@lang('translate.all')</option>
                                        <option value="IsActive">@lang('translate.active')</option>
                                        <option value="InActive">@lang('translate.inactive')</option>
                                    </select>
                                    <!--end::Select2-->
                                </div>

                                <a href="{{ route('vendors.create') }}" class="btn btn-primary">@lang('translate.add') @lang('translate.vendor')</a>


                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="table-responsive">

                            <!--begin::Table-->
                            <table class="table  align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_vendors">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">

                                        <th class="min-w-10px d-none">vendor Id</th>
                                        <th class="text-start min-w-70px">@lang('translate.name') @lang('translate.and') @lang('translate.email')</th>
                                        <th class="text-center min-w-50px">@lang('translate.phone')</th>
{{--                                        <th class="text-center min-w-50px">Email</th>--}}
                                        <th class="text-center min-w-50px">@lang('translate.supplier_code')</th>
                                        <th class="text-center min-w-50px">@lang('translate.comission')</th>
                                        <th class="text-center min-w-50px">@lang('translate.status')</th>
                                        <th class="text-center min-w-70px">@lang('translate.actions')</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    @forelse ($vendors as $vendor)
                                        <tr>

                                            <td class="d-none">
                                                <div class="d-flex align-items-center">
                                                    <!--begin::Thumbnail-->

                                                    <!--end::Thumbnail-->
                                                    <div class="ms-5">
                                                        <!--begin::Title-->
                                                        <a href="{{ route('vendors.show', $vendor) }}"
                                                            class="text-gray-800 text-hover-primary fs-5 fw-bold"
                                                            data-vendor-filter="vendor_id">{{ $vendor->id }}</a>
                                                        <!--end::Title-->
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-start pe-0 text-black" >
                                                <span class="fs-4" style="font-weight: 700" data-vendor-filter="vendor_name">{{ $vendor->name }}</span><br>
                                                <span class="text-gray-600 fw-semibold">{{ $vendor->email }}</span>
                                            </td>
                                            <td class="text-center pe-0 text-black"><br>{{ $vendor->phone }}</td>
{{--                                            <td class="text-center pe-0 text-black">{{ $vendor->email }}</td>--}}
                                            <td class="text-center pe-0 text-black">{{ $vendor->supplier_code }}</td>
                                            <td class="text-center pe-0 text-black">{{ $vendor->commission }} %</td>


                                            <td class="text-center pe-0 pl-20 text-black"
                                                data-order="@if ($vendor->status == 'activated') IsActive
                                                @else
                                                InActive @endif">
                                                <p class="d-none">
                                                    @if ($vendor->status == 'activated')
                                                        IsActive
                                                    @else
                                                        InActive
                                                    @endif
                                                </p>
                                                <label class="form-check form-switch form-check-custom form-check-solid justify-content-center">
                                                    <input class="form-check-input h-20px w-30px vendor-toggle" type="checkbox"
                                                        value="1" name="status" id="vendorToggle{{ $vendor->id }}"
                                                        data-vendor-id="{{ $vendor->id }}"
                                                        @if ($vendor->status == 'activated') checked @endif />
                                                    <span class="form-check-label fw-semibold text-muted">
                                                        @lang('translate.active')
                                                    </span>
                                                </label>
                                            </td>


                                            <td class="text-center">
                                                <a href="#"
                                                    class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">@lang('translate.actions')
                                                    <i class="ki-outline ki-down fs-5 ms-1"></i></a>
                                                <!--begin::Menu-->
                                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                                    data-kt-menu="true">

                                                    <div class="menu-item px-3">
                                                        <a href="{{ route('vendor.places', $vendor) }}"
                                                            class="menu-link px-3">@lang('translate.view') @lang('translate.places')</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="{{ route('vendor.services', $vendor) }}"
                                                            class="menu-link px-3">@lang('translate.view') @lang('translate.services')</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="{{ route('vendors.edit', $vendor) }}"
                                                            class="menu-link px-3">@lang('translate.edit')</a>
                                                    </div>


                                                    <!--begin::Menu item-->
                                                    <div class="menu-item px-3">
                                                        <a href="" class="menu-link px-3"
                                                            data-vendor-filter="delete_row">@lang('translate.Delete')</a>
                                                    </div>
                                                    <!--end::Menu item-->
                                                </div>
                                                <!--end::Menu-->
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::universitys-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->

    </div>
    <script src="{{ asset('assets/js/custom/admin/vendor.js') }}"></script>

    <script>
        document.querySelectorAll('.vendor-toggle').forEach(function(toggle) {
            toggle.addEventListener('change', function() {
                var vendorId = this.dataset.vendorId;
                var status = this.checked ? 1 : 0;
                $.ajax({
                    url: `/admin/vendors/status/${vendorId}/?status=${status}`,
                    type: "GET",
                    dataType: "JSON",
                    processData: false,
                    contentType: false,

                    success: function(response) {

                        if (response.errors) {
                            console.log(response);
                            var errorMsg = '';
                            $.each(response.errors, function(field, errors) {
                                $.each(errors, function(index, error) {
                                    errorMsg += error + '<br>';
                                });
                            });
                            iziToast.error({
                                message: errorMsg,
                                position: 'topRight'
                            });

                        } else {
                            iziToast.success({
                                message: response.message,
                                position: 'topRight'
                            });


                        }

                    },
                    error: function(xhr, status, error) {
                        console.log(error);

                        iziToast.error({
                            message: 'An error occurred: ' + error,
                            position: 'topRight'
                        });
                    }
                });

            });
        });
    </script>
@endsection
