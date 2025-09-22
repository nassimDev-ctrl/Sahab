@extends('admin.empty')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        @include('admin.components.page-title-component', [
                'title' => __('translate.edit').' '.__('translate.profile'),
                'item' => __('translate.home'),
            ])
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid" style="padding: 50px; margin: 10px">
                <!--begin::Basic info-->
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_profile_details" aria-expanded="true"
                        aria-controls="kt_account_profile_details">
                        <!--begin::Card title-->
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">@lang('translate.edit') @lang('translate.profile')</h3>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--begin::Card header-->
                    <!--begin::Content-->
                    <div id="kt_profile_details" class="collapse show">
                        <!--begin::Form-->
                        <form id="kt_edit_profile_form" method="POST" class="form" action="{{ route('profile.update') }}"
                            data-kt-redirect="{{ route('profile') }}">
                            @csrf
                            <!--begin::Card body-->

                            <div class="card-body border-top p-9">


                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('translate.email')</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="email"
                                            class="form-control form-control-lg form-control-solid" placeholder="email"
                                            value="{{ Auth::guard('admin')->user()->email }}" />
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('translate.old_password')</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="old_pass"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="@lang('translate.old_password')" />
                                    </div>
                                    <!--end::Col-->
                                </div>

                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('translate.new_password')</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="new_pass"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="@lang('translate.new_password')" />
                                    </div>
                                    <!--end::Col-->
                                </div>




                                <!--begin::Actions-->

                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                    <a href="{{ route('admin') }}"
                                        class="btn btn-light btn-active-light-primary me-2">@lang('translate.discard')</a>
                                    <button type="submit" class="btn btn-primary" id="btn_edit_form">
                                        <span class="indicator-label">@lang('translate.save')</span>
                                        <span class="indicator-progress">@lang('translate.please_wait')
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                </div>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Basic info-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->

    </div>

<script src="{{ asset('assets/js/custom/admin/update-profile.js') }}"></script>

@endsection
