<div class="modal fade" data-my-id="{{ $promocode->id }}" id="kt_modal_edit_promocode{{ $promocode->id }}" tabindex="-1"
    aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Form-->
            <form class="form" action="{{ route('promocodes.update', $promocode) }}"
                id="kt_modal_edit_promocode_form{{ $promocode->id }}" data-kt-redirect="{{ route('promocodes.index') }}">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                <!--begin::Modal header-->
                <div class="modal-header" id="kt_modal_edit_promocode_header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bold">@lang('translate.edit') @lang('translate.promocode')</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div id="kt_modal_edit_promocode_close{{ $promocode->id }}"
                        class="btn btn-icon btn-sm btn-active-icon-primary">
                        <i class="ki-outline ki-cross fs-1"></i>
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->

                <div class="modal-body py-10 px-lg-17">
                    <!--begin::Scroll-->
                    <div class="scroll-y me-n7 pe-7" id="kt_modal_edit_promocode_scroll" data-kt-scroll="true"
                        data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                        data-kt-scroll-dependencies="#kt_modal_edit_promocode_header"
                        data-kt-scroll-wrappers="#kt_modal_edit_promocode_scroll" data-kt-scroll-offset="300px">


                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fs-6 fw-semibold mb-2">@lang('translate.code')</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-solid"
                                placeholder="@lang('translate.code')" name="code" value="{{ $promocode->code }}" />
                            <!--end::Input-->
                        </div>
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fs-6 fw-semibold mb-2">@lang('translate.discount')</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-solid"
                                placeholder="@lang('translate.discount')" name="discount" value="{{ $promocode->discount }}" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-stack">
                                <!--begin::Label-->
                                <div class="me-5">
                                    <!--begin::Label-->
                                    <label class="fs-6 fw-semibold">@lang('translate.active') ?</label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <div class="fs-7 fw-semibold text-muted">If you want to make this promocodes Active
                                    </div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Label-->
                                <!--begin::Switch-->
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <!--begin::Input-->
                                    <input class="form-check-input" name="status" type="checkbox" value="1"
                                        id="kt_modal_edit_promocode_active"
                                        @if ($promocode->is_active == 1) @checked(true) @endif />
                                    <!--end::Input-->
                                    <!--begin::Label-->
                                    <span class="form-check-label fw-semibold text-muted"
                                        for="kt_modal_edit_promocode_active">Yes</span>
                                    <!--end::Label-->
                                </label>
                                <!--end::Switch-->
                            </div>
                            <!--begin::Wrapper-->
                        </div>

                    </div>
                    <!--end::Scroll-->
                </div>
                <!--end::Modal body-->
                <!--begin::Modal footer-->
                <div class="modal-footer flex-center">
                    <!--begin::Button-->
                    <button type="reset" id="kt_modal_edit_promocode_cancel{{ $promocode->id }}"
                        class="btn btn-light me-3">@lang('translate.discard')</button>
                    <!--end::Button-->
                    <!--begin::Button-->
                    <button type="submit" id="kt_modal_edit_promocode_submit{{ $promocode->id }}"
                        class="btn btn-primary">
                        <span class="indicator-label">@lang('translate.Submit')</span>
                        <span class="indicator-progress">@lang('translate.please_wait')
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                    <!--end::Button-->
                </div>
                <!--end::Modal footer-->
            </form>
            <!--end::Form-->
        </div>
    </div>
</div>
