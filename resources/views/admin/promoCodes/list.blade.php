@extends('admin.empty')

@section('content')
    @include('admin.promoCodes.add-promoCode-modal')
    <div class="app-main flex-column flex-row-fluid " id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            @include('admin.components.page-title-component', [
                'title' => __('translate.promo-codes'),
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
                                    <input type="text" data-promocode-filter="search"
                                        class="form-control form-control-solid w-250px ps-12"
                                        placeholder="@lang('translate.search') @lang('translate.promocode')" />
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">


                                <div class="w-100 mw-150px">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('translate.status')"
                                        data-promocode-filter="status">
                                        <option></option>
                                        <option value="all">@lang('translate.all')</option>
                                        <option value="IsActive">@lang('translate.active')</option>
                                        <option value="InActive">@lang('translate.inactive')</option>
                                    </select>
                                    <!--end::Select2-->
                                </div>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#kt_modal_add_promocode"
                                    class="btn btn-primary">@lang('translate.add') @lang('translate.promocode')</button>

                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="table-responsive">

                            <!--begin::Table-->
                            <table class="table  align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_promocodes">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">

                                        <th class="min-w-10px d-none">promocode Id</th>
                                        <th class="text-center min-w-70px">@lang('translate.code')</th>
                                        <th class="text-center min-w-70px">@lang('translate.discount')</th>
                                        <th class="text-center min-w-70px">@lang('translate.status')</th>
                                        <th class="text-center min-w-70px">@lang('translate.created_at')</th>
                                        <th class="text-center min-w-70px">@lang('translate.actions')</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    @forelse ($promocodes as $promocode)
                                        @include('admin.promoCodes.edit-promoCode-modal', $promocode)
                                        <tr>

                                            <td class="d-none">
                                                <div class="d-flex align-items-center">
                                                    <!--begin::Thumbnail-->

                                                    <!--end::Thumbnail-->
                                                    <div class="ms-5">
                                                        <!--begin::Title-->
                                                        <a type="button"
                                                            class="text-gray-800 text-hover-primary fs-5 fw-bold"
                                                            data-promocode-filter="promocode_id">{{ $promocode->id }}</a>
                                                        <!--end::Title-->
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center pe-0 fs-5 text-black"
                                                data-promocode-filter="promocode_name">
                                                {{ $promocode->code }}</td>
                                            <td class="text-center pe-0 fs-5 text-black"
                                                data-promocode-filter="promocode_name">
                                                {{ $promocode->discount }}</td>




                                            <td class="text-center pe-0 pl-20 text-black"
                                                data-order="@if ($promocode->is_active == 1) Active
                                                @else
                                                InActive @endif">

                                                <p class="d-none ">
                                                    @if ($promocode->is_active == 1)
                                                        IsActive
                                                    @else
                                                        InActive
                                                    @endif
                                                </p>
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid justify-content-center">
                                                    <input class="form-check-input h-20px w-30px promocode-toggle"
                                                        type="checkbox" value="1" name="status"
                                                        id="promocodeToggle{{ $promocode->id }}"
                                                        data-promocode-id="{{ $promocode->id }}"
                                                        @if ($promocode->is_active == 1) checked @endif />
                                                    <span class="form-check-label fw-semibold text-muted">
                                                        @lang('translate.active')
                                                    </span>
                                                </label>
                                            </td>
                                            <td class="text-center pe-0 fs-5 text-black">
                                                {{ \Carbon\Carbon::parse($promocode->created_at)->format('Y/m/d') }}</td>
                                            <td class="text-center">


                                                <!--begin::Menu item-->
                                                <div class="menu-item">

                                                    <a href="javascript:;" data-bs-toggle="modal"
                                                        class="btn btn-sm btn-icon btn-light"
                                                        data-bs-target="#kt_modal_edit_promocode{{ $promocode->id }}"
                                                        data-promocode-filter="edit_row">
                                                        <span>
                                                            <i class="ki-duotone ki-pencil fs-1 text-sucess">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                                <span class="path4"></span>
                                                            </i>
                                                        </span>

                                                    </a>

                                                    <a href="javascript:;" class="btn btn-sm btn-icon btn-light">
                                                        <span data-promocode-filter="delete_row">
                                                            <i class="ki-duotone ki-trash fs-1 text-danger">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                                <span class="path4"></span>
                                                            </i>
                                                            {{-- delete --}}
                                                        </span>
                                                    </a>
                                                </div>
                                                <!--end::Menu item-->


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
    <script src="{{ asset('assets/js/custom/admin/add-promcode.js') }}"></script>
    <script src="{{ asset('assets/js/custom/admin/promocodes.js') }}"></script>

    <script>
        document.querySelectorAll('.promocode-toggle').forEach(function(toggle) {
            toggle.addEventListener('change', function() {
                var promocodeId = this.dataset.promocodeId;
                var status = this.checked ? 1 : 0;
                $.ajax({
                    url: `/admin/promocodes/status/${promocodeId}/?status=${status}`,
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
