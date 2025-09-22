@extends('admin.empty')

@section('content')
    @if (Session('alert'))
        <div class="alert alert-dark border-0 alert-dismissible fade show ">
            <div class="d-flex align-items-center">
                <div class="font-35 text-black"><i class="bi bi-bookmark-check-fill fs-1"></i>
                </div>
                <div class="ms-3">
                    <div class="text-black">{{ Session('alert') }}</div>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (count($errors) > 0)
        <div class="alert border-0 alert-dismissible fade show ">
            <div class="d-flex align-items-center">
                <div class="font-35 text-black"><i class='bx bxs-message-square-x'></i>
                </div>
                <div class="ms-3">
                    @foreach ($errors->all() as $error)
                        <div class="text-black">{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div id="kt_app_content_container" class="app-container container-xxl px-0">

        @include('admin.components.page-title-component', [
            'title' => __('translate.Ad Pop Up'),
            'item' => __('translate.home'),
        ])
        <div class="card card-flush">
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-ecommerce-category-filter="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('translate.Search Advertisment') }}" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a href="javascript:void(0)" data-toggle="tooltip" id="addClick" title="Add"
                        class="add btn btn-primary">{{ __('translate.Add Advertisment') }}</a>
                </div>
            </div>
            <div class="card-body pt-0">
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_category_table">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" type="checkbox" data-kt-check="true"
                                        data-kt-check-target="#kt_ecommerce_category_table .form-check-input"
                                        value="1" />
                                </div>
                            </th>
                            <th class="text-start ">{{ __('translate.Image') }}</th>
                            <th class="text-start ">{{ __('translate.Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @foreach ($data as $banner)
                            <tr>
                                <td>
                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="1" />
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="javascript:;" class="symbol symbol-circle symbol-75px">
                                            <span class="symbol-label"
                                                style="background-size:cover;background-image:url({{ asset($banner->image) }});"></span>
                                        </a>
                                    </div>
                                </td>


                                <td class="text-start">
                                    <a href="#"
                                        class="btn btn-sm btn-light btn-active-light-primary btn-flex btn-center"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        {{ __('translate.Action') }}
                                        <i class="ki-duotone ki-down fs-5 ms-1"></i>
                                    </a>

                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{ $banner->id }}"
                                                title="Delete"
                                                class="delete menu-link px-3">{{ __('translate.Delete') }}</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <label class="modal-title text-text-bold-600"
                        id="title">{{ __('translate.Add Advertisment') }}</label>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </div>
                </div>
                <form action="#" method="post" id="editFromData">
                    @csrf
                    <input type="hidden" name="_id" id="_id">
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-12 fv-row mt-5">
                                <label for="roundText"> {{ __('translate.Image') }} <label class="text-danger">(width
                                        430px * height 932px)</label>
                                    <span class="ms-1" data-bs-toggle="tooltip"
                                        title="{{ __('translate.Please make sure that the image you are uploading has dimensions of 430 Px width and 932 Px height to ensure proper display') }}">
                                        <i class="ki-duotone ki-information-5 text-gray-500 fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </span></label>
                                <div class="container">
                                    <section id="draggable-cards">
                                        <div class="row match-height" id="card-drag-area"></div>
                                    </section>
                                </div>

                                <div class="col-md-12">
                                    <fieldset class="form-group">
                                        <div class="needsclick dropzone" id="document-dropzone">
                                        </div> <br>
                                    </fieldset>
                                </div>

                                <label for="" class="d-none" id="image_label"></label>
                            </div>

                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="reset" class="btn btn-light me-3"
                            data-bs-dismiss="modal">{{ __('translate.Close') }}</button>
                        <input type="submit" id="saveBtn" class="btn btn-primary"
                            value="{{ __('translate.Submit') }}">
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/custom/apps/ecommerce/catalog/banner.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/dropzone.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/dropzone.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/basic.css" rel="stylesheet" />

    <script>
        Dropzone.autoDiscover = false;
        var uploadedDocumentMap = {}
        var alesDropZone = new Dropzone("#document-dropzone", {
            url: '{{ route('projects.storeMedia', ['table' => 'advertisment']) }}',
            maxFiles: 1,
            maxFilesize: 2, // MB
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            acceptedFiles: ".jpeg,.jpg,.png,.gif",
            processing: function() {
                $('#saveBtn').prop('disabled', true);
                toastr.options.positionClass = 'toast-top-center';
                toastr.warning('Please Wait For Upload');
            },
            init: function() {
                this.on('addedfile', function(file) {
                    if (this.files.length > 1) {
                        this.removeFile(this.files[1]);
                        toastr.options.positionClass = 'toast-top-center';
                        toastr.success('لايمكن رفع اكثر من ملف');
                    }
                });
                // this.hiddenFileInput.removeAttribute('multiple');
            },
            success: function(file, response) {
                $('#editFromData').append('<input type="hidden" name="image" value="' + response.name +
                    '" required>')

                uploadedDocumentMap[file.name] = response.name
                $('#saveBtn').prop('disabled', false);
            },
            removedfile: function(file) {
                file.previewElement.remove()
                var name = ''
                if (typeof file.file_name !== 'undefined') {
                    name = file.file_name
                } else {
                    name = uploadedDocumentMap[file.name]
                }
                $('#editFromData').find('input[name="image"][value="' + name + '"]').remove()
            },

        });
    </script>

    <script>
        $(".add").click(function(e) {
            e.preventDefault();
            $("#saveBtn").html("ADD");
            $('#_id').val('');
            $('#editFromData').trigger("reset");
            $("#inlineForm").modal("show");
        });

        $("#saveBtn").click(function(e) {
            e.preventDefault();


            $("#saveBtn").html('Save Loading ..');
            $("#saveBtn").attr('disabled', true);
            var card_id = $("#_id").val();
            var method = "post";
            var url = "{{ route('advertisment.store') }}";
            if (card_id) {
                url = "{{ route('advertisment.index') }}" + '/' + card_id
                method = "PATCH";
            }
            $.ajax({

                data: $('#editFromData').serialize(),

                url: url,

                type: method,

                dataType: 'json',
                timeout: 4000,
                success: function(data) {
                    $("#saveBtn").html(' Save');
                    $("#saveBtn").attr('disabled', false);
                    $('#editFromData').trigger("reset");
                    showSuccesFunction();
                    $("#inlineForm").modal('hide');
                    $(".swal2-confirm").on("click", function() {

                        location.reload();
                    });
                },

                error: function(data) {
                    $("#saveBtn").html('Save');
                    $("#saveBtn").attr('disabled', false);
                    Swal.fire({
                        type: "error",
                        title: "{{ __('translate.Please fill the image before saving.') }}",

                        confirmButtonClass: "btn btn-primary"
                    });
                    $("#inlineForm").modal('hide');

                }

            });
        }); // end save , update record data

        $('body').on('click', '.delete', function() {
            var banner_id = $(this).data("id");

            sweetConfirm(function(confirmed) {
                if (confirmed) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('advertisment.index') }}" + '/' + banner_id,
                        data: {
                            '_token': '{{ csrf_token() }}'
                        },
                        success: function(data) {
                            showSuccesFunction();
                            $(".swal2-confirm").on("click", function() {

                                location.reload();
                            });
                        },
                        error: function(data) {}
                    });
                }

            });

        }); // end delete row
    </script>
@endsection
