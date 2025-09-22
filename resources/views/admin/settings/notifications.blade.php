@extends('admin.empty')

@section('content')
    @include('admin.components.page-title-component', [
        'title' => __('translate.notification'),
        'item' => __('translate.home'),
    ])
    <div class="card card-flush m-10">
        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <input type="text" data-kt-ecommerce-notification-filter="search"
                        class="form-control form-control-solid w-250px ps-12"
                        placeholder="{{ __('translate.Search notification') }}" />
                </div>
            </div>
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <a href="javascript:void(0)" data-toggle="tooltip" title="Add"
                    class="add btn btn-primary">{{ __('translate.Add notification') }}</a>
            </div>
        </div>
        <div class="card-body pt-0">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_notification_table">
                <thead>
                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input class="form-check-input" type="checkbox" data-kt-check="true"
                                    data-kt-check-target="#kt_ecommerce_notification_table .form-check-input"
                                    value="1" />
                            </div>
                        </th>
                        <th class="min-w-200px text-start">{{ __('translate.Title') }}</th>
                        <th class="text-start min-w-100px">{{ __('translate.Description') }}</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($data as $notif)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="1" />
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="javascript:;" class="symbol symbol-50px">
                                        <span class="symbol-label"
                                            style="background-image:url({{ asset($notif->image) }})"></span>
                                    </a>
                                    <div class="ms-5">
                                        <a href="javascript:;" class="text-gray-800 text-hover-primary fs-5 fw-bold"
                                            data-kt-ecommerce-notification-filter="post_name">
                                            @if (app()->getLocale() == 'en')
                                                {{ $notif->title }}
                                            @else
                                                {{ $notif->title_ar }}
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="text-start pe-0">
                                {{ $notif->description }}
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <label class="modal-title text-text-bold-600"
                        id="title">{{ __('translate.Add notification') }}</label>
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

                            <div class="col-md-6 fv-row">
                                <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                                    <span class="required">{{ __('translate.Title') }}</span>
                                </label>
                                <input type="text" class="form-control form-control-solid" name="title"
                                    id="title" />
                            </div>

                            <div class="col-md-6 fv-row">
                                <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                                    <span class="required">{{ __('translate.Description') }}</span>
                                </label>
                                <textarea name="description" id="description" cols="50" rows="5" class="form-control form-control-solid"></textarea>
                            </div>
                            <label for="roundText"> {{ __('translate.Image') }}</label>
                            <div class="fv-row mb-2 mt-0">
                                <div class="dropzone" id="document-dropzone">
                                    <div class="dz-message needsclick " id="card-drag-area">
                                        <i class="ki-duotone ki-file-up text-primary fs-3x">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div class="ms-4">
                                            <h3 class="fs-5 fw-bold text-gray-900 mb-1">
                                                {{ __('translate.Drop image here or click to upload.') }}</h3>
                                            <span
                                                class="fs-7 fw-semibold text-gray-400">{{ __('translate.Upload up to 1 image') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="reset" class="btn btn-light me-3"
                            data-bs-dismiss="modal">{{ __('translate.Close') }}</button>
                        <input type="submit" id="saveBtn" class="btn btn-primary"
                            value="{{ __('translate.Save') }}">
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/custom/apps/ecommerce/catalog/notification.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/dropzone.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/dropzone.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.3.0/basic.css" rel="stylesheet" />

    <script>
        Dropzone.autoDiscover = false;
        var uploadedDocumentMap = {}
        var alesDropZone = new Dropzone("#document-dropzone", {
            url: '{{ route('projects.storeMedia', ['table' => 'notification']) }}',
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
                $('#editFromData').append('<input type="hidden" name="image" value="' + response.name + '">')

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
            $('#saveBtn').prop('disabled', true);

        });

        $("#saveBtn").click(function(e) {
            e.preventDefault();
            let isValid = true;

            // Validate title(en)
            const title = document.querySelector("input[name='title']");
            const titleValue = title.value.trim();
            if (titleValue === "") {
                showError(title, "{{ __('translate.Please enter a title') }}");
                isValid = false;
            } else {
                hideError(title);
            }

            // Validate title(en)
            const description = document.getElementById("description");
            const descriptionValue = description.value.trim();
            if (descriptionValue === "") {
                showError(description, "{{ __('translate.Please enter a Description') }}");
                isValid = false;
            } else {
                hideError(description);
            }


            if (isValid) {
                $("#saveBtn").html('Save Loading ..');
                $("#saveBtn").attr('disabled', true);
                var card_id = $("#_id").val();
                var method = "post";
                var url = "{{ route('notification.store') }}";
                if (card_id) {
                    url = "{{ route('notification.index') }}" + '/' + card_id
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
                        showErrorFunction();
                        $("#inlineForm").modal('hide');

                    }

                });
            }
        }); // end save , update record data
        function showError(input, message) {
            const parent = input.parentElement;
            const error = parent.querySelector(".error-message");

            if (!error) {
                const errorMessage = document.createElement("div");
                errorMessage.className = "error-message";
                errorMessage.innerText = message;
                parent.appendChild(errorMessage);
            }
        }

        function hideError(input) {
            const parent = input.parentElement;
            const error = parent.querySelector(".error-message");

            if (error) {
                parent.removeChild(error);
            }
        }
    </script>
@endsection
