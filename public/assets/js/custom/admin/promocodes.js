"use strict";
var KTAppPromocode = (function () {
    var t,
        e,
        n = () => {
            t.querySelectorAll('[data-promocode-filter="delete_row"]').forEach(
                (t) => {
                    t.addEventListener("click", function (t) {
                        t.preventDefault();
                        const n = t.target.closest("tr"),
                            r = n.querySelector(
                                '[data-promocode-filter="promocode_name"]'
                            ).innerText,
                            id = n.querySelector(
                                '[data-promocode-filter="promocode_id"]'
                            ).innerText;
                        Swal.fire({
                            text: "Are you sure you want to delete " + r + "?",
                            icon: "warning",
                            showCancelButton: !0,
                            buttonsStyling: !1,
                            confirmButtonText: "Yes, delete!",
                            cancelButtonText: "No, cancel",
                            customClass: {
                                confirmButton: "btn fw-bold btn-danger",
                                cancelButton:
                                    "btn fw-bold btn-active-light-primary",
                            },
                        }).then(function (t) {
                            t.value
                                ? $.ajax({
                                      url: `/admin/promocodes/${id}`,
                                      type: "DELETE",
                                      processData: false,
                                      contentType: false,

                                      success: function (response) {
                                          Swal.fire({
                                              text:
                                                  "You have deleted " +
                                                  r +
                                                  "!.",
                                              icon: "success",
                                              buttonsStyling: !1,
                                              confirmButtonText: "Ok, got it!",
                                              customClass: {
                                                  confirmButton:
                                                      "btn fw-bold btn-primary",
                                              },
                                          }).then(function () {
                                              e.row($(n)).remove().draw();
                                          });
                                      },

                                      error: function (xhr, status, error) {
                                          console.log(error);
                                          Swal.fire({
                                              text: r + " was not deleted.",
                                              icon: "error",
                                              buttonsStyling: !1,
                                              confirmButtonText: "Ok, got it!",
                                              customClass: {
                                                  confirmButton:
                                                      "btn fw-bold btn-primary",
                                              },
                                          });
                                      },
                                  })
                                : "cancel" === t.dismiss &&
                                  Swal.fire({
                                      text: r + " was not deleted.",
                                      icon: "error",
                                      buttonsStyling: !1,
                                      confirmButtonText: "Ok, got it!",
                                      customClass: {
                                          confirmButton:
                                              "btn fw-bold btn-primary",
                                      },
                                  });
                        });
                    });
                }
            );
        },
        nf = () => {
            t.querySelectorAll('[data-promocode-filter="edit_row"]').forEach(
                (t) => {
                    var i = new bootstrap.Modal(t.dataset.bsTarget);
                    var uu = document.querySelector(t.dataset.bsTarget);
                    var r = document.querySelector(
                        `#kt_modal_edit_promocode_form${uu.dataset.myId}`
                    );
                    var tt = document.querySelector(
                        `#kt_modal_edit_promocode_submit${uu.dataset.myId}`
                    );
                    var e = document.querySelector(
                        `#kt_modal_edit_promocode_cancel${uu.dataset.myId}`
                    );
                    var o = document.querySelector(
                        `#kt_modal_edit_promocode_close${uu.dataset.myId}`
                    );
                    var n = FormValidation.formValidation(r, {
                        fields: {
                            code: {
                                validators: {
                                    notEmpty: { message: "code is required" },
                                },
                            },
                            discount: {
                                validators: {
                                    notEmpty: {
                                        message: "discount is required",
                                    },
                                },
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap5({
                                rowSelector: ".fv-row",
                                eleInvalidClass: "",
                                eleValidClass: "",
                            }),
                        },
                    });

                    tt.addEventListener("click", function (e) {
                        e.preventDefault(),
                            n &&
                                n.validate().then(function (e) {
                                    var formData = new FormData(r);

                                    console.log("validated!"),
                                        "Valid" == e
                                            ? (tt.setAttribute(
                                                  "data-kt-indicator",
                                                  "on"
                                              ),
                                              (tt.disabled = !0),
                                              $.ajax({
                                                  url: r.action,
                                                  type: "POST",
                                                  data: formData,
                                                  processData: false,
                                                  contentType: false,

                                                  success: function (response) {
                                                      tt.removeAttribute(
                                                          "data-kt-indicator"
                                                      ),
                                                          Swal.fire({
                                                              text: "promocode has been successfully updated!",
                                                              icon: "success",
                                                              buttonsStyling:
                                                                  !1,
                                                              confirmButtonText:
                                                                  "Ok, got it!",
                                                              customClass: {
                                                                  confirmButton:
                                                                      "btn btn-primary",
                                                              },
                                                          }).then(function (e) {
                                                              e.isConfirmed &&
                                                                  (i.hide(),
                                                                  (tt.disabled =
                                                                      !1),
                                                                  (window.location =
                                                                      r.getAttribute(
                                                                          "data-kt-redirect"
                                                                      )));
                                                          });
                                                  },

                                                  error: function (
                                                      xhr,
                                                      status,
                                                      error
                                                  ) {
                                                      tt.removeAttribute(
                                                          "data-kt-indicator"
                                                      ),
                                                          (tt.disabled = !1),
                                                          console.log(error);
                                                      Swal.fire({
                                                          text: "promocode was not updated try again.",
                                                          icon: "error",
                                                          buttonsStyling: !1,
                                                          confirmButtonText:
                                                              "Ok, got it!",
                                                          customClass: {
                                                              confirmButton:
                                                                  "btn fw-bold btn-primary",
                                                          },
                                                      });
                                                  },
                                              }))
                                            : Swal.fire({
                                                  text: "Sorry, looks like there are some errors detected, please try again.",
                                                  icon: "error",
                                                  buttonsStyling: !1,
                                                  confirmButtonText:
                                                      "Ok, got it!",
                                                  customClass: {
                                                      confirmButton:
                                                          "btn btn-primary",
                                                  },
                                              });
                                });
                    }),
                        e.addEventListener("click", function (t) {
                            t.preventDefault(),
                                Swal.fire({
                                    text: "Are you sure you would like to cancel?",
                                    icon: "warning",
                                    showCancelButton: !0,
                                    buttonsStyling: !1,
                                    confirmButtonText: "Yes, cancel it!",
                                    cancelButtonText: "No, return",
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                        cancelButton: "btn btn-active-light",
                                    },
                                }).then(function (t) {
                                    t.value
                                        ? (r.reset(), i.hide())
                                        : "cancel" === t.dismiss &&
                                          Swal.fire({
                                              text: "Your form has not been cancelled!.",
                                              icon: "error",
                                              buttonsStyling: !1,
                                              confirmButtonText: "Ok, got it!",
                                              customClass: {
                                                  confirmButton:
                                                      "btn btn-primary",
                                              },
                                          });
                                });
                        }),
                        o.addEventListener("click", function (t) {
                            t.preventDefault(),
                                Swal.fire({
                                    text: "Are you sure you would like to cancel?",
                                    icon: "warning",
                                    showCancelButton: !0,
                                    buttonsStyling: !1,
                                    confirmButtonText: "Yes, cancel it!",
                                    cancelButtonText: "No, return",
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                        cancelButton: "btn btn-active-light",
                                    },
                                }).then(function (t) {
                                    t.value
                                        ? (r.reset(), i.hide())
                                        : "cancel" === t.dismiss &&
                                          Swal.fire({
                                              text: "Your form has not been cancelled!.",
                                              icon: "error",
                                              buttonsStyling: !1,
                                              confirmButtonText: "Ok, got it!",
                                              customClass: {
                                                  confirmButton:
                                                      "btn btn-primary",
                                              },
                                          });
                                });
                        });
                }
            );
        };
    return {
        init: function () {
            (t = document.querySelector("#kt_datatable_promocodes")) &&
                ((e = $(t).DataTable({
                    info: !1,
                    order: [],
                    pageLength: 10,
                    columnDefs: [
                        {
                            orderable: !1,
                            targets: 0,
                        },
                        {
                            orderable: !0,
                            targets: 1,
                        },
                    ],
                })).on("draw", function () {
                    n();
                    nf();
                }),
                document
                    .querySelector('[data-promocode-filter="search"]')
                    .addEventListener("keyup", function (t) {
                        e.search(t.target.value).draw();
                    }),
                (() => {
                    const t = document.querySelector(
                        '[data-promocode-filter="status"]'
                    );
                    $(t).on("change", (t) => {
                        let n = t.target.value;
                        "all" === n && (n = ""), e.column(3).search(n).draw();
                    });
                })(),
                n(),
                nf());
        },
    };
})();
KTUtil.onDOMContentLoaded(function () {
    KTAppPromocode.init();
});
