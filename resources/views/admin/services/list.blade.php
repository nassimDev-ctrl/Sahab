@extends('admin.empty')

@section('content')
    <div class="app-main flex-column flex-row-fluid " id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            @include('admin.components.page-title-component', [
                'title' => __('translate.services'),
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
                                    <input type="text" data-service-filter="search"
                                        class="form-control form-control-solid w-250px ps-12"
                                        placeholder="@lang('translate.search') @lang('translate.services')" />
                                </div>
                                <!--end::Search-->


                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar">
                                <!--begin::Toolbar-->
                                <div class="d-flex justify-content-end" data-service-toolbar="base">
                                    <!--begin::Filter-->
                                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                                        data-kt-menu-servicement="bottom-end">
                                        <i class="ki-outline ki-filter fs-2"></i>@lang('translate.filters')</button>
                                    <!--begin::Menu 1-->
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                                        id="kt-toolbar-filter">
                                        <!--begin::Header-->
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <!--end::Header-->
                                        <!--begin::Separator-->
                                        <div class="separator border-gray-200"></div>
                                        <!--end::Separator-->
                                        <!--begin::Content-->
                                        <div class="px-7 py-5" data-service-filter="form">

                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fs-5 fw-semibold mb-3">@lang('translate.available'):</label>
                                                <!--end::Label-->
                                                <!--begin::Options-->
                                                <div class="d-flex flex-row flex-wrap fw-semibold"
                                                    data-service-filter="available">
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="available"
                                                            value="all" checked="checked" />
                                                        <span class="form-check-label text-gray-600">@lang('translate.all')</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="available"
                                                            value="IsActive" />
                                                        <span class="form-check-label text-gray-600">@lang('translate.available')</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3">
                                                        <input class="form-check-input" type="radio" name="available"
                                                            value="InActive" />
                                                        <span class="form-check-label text-gray-600">@lang('translate.not') @lang('translate.available')</span>
                                                    </label>
                                                    <!--end::Option-->

                                                </div>
                                                <!--end::Options-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fs-5 fw-semibold mb-3">Bookable Status:</label>
                                                <!--end::Label-->
                                                <!--begin::Options-->
                                                <div class="d-flex flex-row flex-wrap fw-semibold"
                                                    data-service-filter="bookable">
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="bookable"
                                                            value="all" checked="checked" />
                                                        <span class="form-check-label text-gray-600">@lang('translate.all')</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="bookable"
                                                            value="IsBookable" />
                                                        <span class="form-check-label text-gray-600">Bookable</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3">
                                                        <input class="form-check-input" type="radio" name="bookable"
                                                            value="NotBookable" />
                                                        <span class="form-check-label text-gray-600">Not Bookable</span>
                                                    </label>
                                                    <!--end::Option-->

                                                </div>
                                                <!--end::Options-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <!--begin::Label-->
                                                <label class="form-label fs-5 fw-semibold mb-3">Featured Status:</label>
                                                <!--end::Label-->
                                                <!--begin::Options-->
                                                <div class="d-flex flex-row flex-wrap fw-semibold"
                                                    data-service-filter="featured">
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="featured"
                                                            value="all" checked="checked" />
                                                        <span class="form-check-label text-gray-600">@lang('translate.all')</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                        <input class="form-check-input" type="radio" name="featured"
                                                            value="IsFeatured" />
                                                        <span class="form-check-label text-gray-600">Featured</span>
                                                    </label>
                                                    <!--end::Option-->
                                                    <!--begin::Option-->
                                                    <label
                                                        class="form-check form-check-sm form-check-custom form-check-solid mb-3">
                                                        <input class="form-check-input" type="radio" name="featured"
                                                            value="NotFeatured" />
                                                        <span class="form-check-label text-gray-600">Not Featured</span>
                                                    </label>
                                                    <!--end::Option-->

                                                </div>
                                                <!--end::Options-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Actions-->
                                            <div class="d-flex justify-content-end">
                                                <button type="reset" class="btn btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true" data-service-filter="reset">Reset</button>
                                                <button type="submit" class="btn btn-primary"
                                                    data-kt-menu-dismiss="true"
                                                    data-service-filter="filter">Apply</button>
                                            </div>
                                            <!--end::Actions-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Menu 1-->
                                    <!--end::Filter-->

                                    <!--begin::Add customer-->
                                    {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_add_customer">Add service</button> --}}
                                    <!--end::Add customer-->
                                </div>
                                <!--end::Toolbar-->

                            </div>
                            <!--end::Card toolbar-->

                            <!--begin::Card body-->
                            <div class="table-responsive">

                                <!--begin::Table-->
                                <table class="table  align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_services">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">

                                            <th class="w-1px d-none">service Id</th>
                                            <th class="text-start min-w-150px">@lang('translate.info')</th>
                                            {{--                                            <th class="text-center min-w-100px">Description</th> --}}
                                            <th class="text-center min-w-100px">@lang('translate.capacity')</th>
                                            <th class="text-center min-w-100px">@lang('translate.duration')</th>
                                            <th class="text-center min-w-100px">@lang('translate.notice_period')</th>
                                            <th class="text-center min-w-100px">@lang('translate.price')</th>
                                            <th class="text-center min-w-100px">@lang('translate.status0') @lang('translate.post')</th>
                                            <th class="text-center min-w-70px">@lang('translate.status0') @lang('translate.booking')</th>
                                            <th class="text-center min-w-70px">@lang('translate.featured')</th>
                                            <th class="text-center min-w-70px">@lang('translate.actions')</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($services as $service)
                                            <tr>

                                                <td class="d-none">
                                                    <div class="d-flex align-items-center">

                                                        <div class="ms-5">
                                                            <!--begin::Title-->
                                                            <a href="{{ route('services.show', $service) }}"
                                                                class="text-gray-800 text-hover-primary fs-5 fw-bold"
                                                                data-service-filter="service_id">{{ $service->id }}</a>
                                                            <!--end::Title-->
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-start pe-0 text-gray-800">
                                                    <div class="d-flex flex-column">
                                                        <a href="{{ route('services.show', $service) }}"
                                                            class="text-black fs-4 text-hover-primary mb-1"
                                                            data-service-filter="service_name">
                                                            <span class="fs-4"
                                                                style="font-weight: 700">{{ $service->title }}</span></a>
                                                        <span class="text-gray-600 fw-semibold">@lang('translate.category') :
                                                            {{ $service->category->title }}</span>
                                                    </div>
                                                </td>
                                                {{--                                                <td class="text-center pe-0 text-gray-800"> --}}
                                                {{--                                                    {{ strlen($service->description) > 50 ? substr($service->description, 0, 50) . '...' : $service->description }} --}}
                                                {{--                                                </td> --}}
                                                <td class="text-center pe-0 text-gray-800">{{ $service->max_capacity }}
                                                </td>
                                                <td class="text-center pe-0 text-gray-800">{{ $service->duration }}</td>

                                                <td class="text-center pe-0 text-gray-800">{{ $service->notice_period }}
                                                </td>
                                                <td class="text-center pe-0 text-gray-800">{{ $service->price }} $</td>


                                                <td class="text-center"
                                                    data-order="@if ($service->available == 1) IsActive
                                                @else
                                                InActive @endif">
                                                    <p class="d-none">
                                                        @if ($service->available == 1)
                                                            IsActive
                                                        @else
                                                            InActive
                                                        @endif
                                                    </p>


                                                    <span
                                                        class="@if ($service->available == 1) badge badge-light-success
                                                    @else
                                                    badge badge-light-danger @endif">
                                                        @if ($service->available == 1)
                                                            Available
                                                        @else
                                                            Not Available
                                                        @endif
                                                    </span>

                                                </td>

                                                <td class="text-center"
                                                    data-order="@if ($service->bookable == 1) IsBookable
                                            @else
                                            NotBookable @endif">
                                                    <p class="d-none">
                                                        @if ($service->bookable == 1)
                                                            IsBookable
                                                        @else
                                                            NotBookable
                                                        @endif
                                                    </p>


                                                    <span
                                                        class="@if ($service->bookable == 1) badge badge-light-success
                                                @else
                                                badge badge-light-danger @endif">
                                                        @if ($service->bookable == 1)
                                                            Bookable
                                                        @else
                                                            Not Bookable
                                                        @endif
                                                    </span>

                                                </td>
                                                <td class="text-center"
                                                    data-order="@if ($service->featured == 1) IsFeatured
                                        @else
                                        NotFeatured @endif">
                                                    <p class="d-none">
                                                        @if ($service->featured == 1)
                                                            IsFeatured
                                                        @else
                                                            NotFeatured
                                                        @endif
                                                    </p>

                                                    <span
                                                        class="@if ($service->featured == 1) badge badge-light-success
                                            @else
                                            badge badge-light-danger @endif">
                                                        @if ($service->featured == 1)
                                                            Featured
                                                        @else
                                                            Not Featured
                                                        @endif
                                                    </span>

                                                </td>


                                                <td class="text-center">
                                                    <a href="#"
                                                        class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-servicement="bottom-end">@lang('translate.actions')
                                                        <i class="ki-outline ki-down fs-5 ms-1"></i></a>
                                                    <!--begin::Menu-->
                                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                                        data-kt-menu="true">

                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('services.show', $service) }}"
                                                                class="menu-link px-3">@lang('translate.view')</a>
                                                        </div>

                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('services.edit', $service) }}"
                                                                class="menu-link px-3">@lang('translate.edit')</a>
                                                        </div>


                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="" class="menu-link px-3"
                                                                data-service-filter="delete_row">@lang('translate.delete')</a>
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
        <script src="{{ asset('assets/js/custom/admin/service.js') }}"></script>

        <script>
            document.querySelectorAll('.service-toggle').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    var serviceId = this.dataset.serviceId;
                    var status = this.checked ? 1 : 0;
                    $.ajax({
                        url: `/admin/services/status/${serviceId}/?status=${status}`,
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
