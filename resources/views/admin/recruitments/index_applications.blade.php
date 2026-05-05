@extends('admin.layout.app')
@section('menu_item_active','recruitments')
@section('title','الوظائف')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.recruitments.index') }}" class="text-muted">الوظائف</a>
        </li>
        <li class="breadcrumb-item">
عرض الطلبات
        </li>
    </ul>
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-title">
                            <h3 class="card-label">الوظائف
                                <span class="d-block text-muted pt-2 font-size-sm">جدول الوظائف</span></h3>
                        </div>
                        <div class="card-toolbar">
                            <a href="{{ route('admin.recruitments.create') }}"
                               class="btn btn-primary font-weight-bolder">
											<span class="svg-icon svg-icon-md">
												<svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<rect x="0" y="0" width="24" height="24"/>
														<circle fill="#000000" cx="9" cy="15" r="6"/>
														<path
                                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                                            fill="#000000" opacity="0.3"/>
													</g>
												</svg>
											</span>إضافة صفحة جديدة</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-7">
                            <div class="row align-items-center">
                                <div class="col-lg-10 col-xl-10">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 my-2 my-md-0">
                                            <div class="input-icon">
                                                <input type="text" class="form-control" placeholder="بحث ..."
                                                       id="kt_datatable_search_query"
                                                       name="q"/>
                                                <span>
																	<i class="flaticon2-search-1 text-muted"></i>
																</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3 my-2 my-md-0">
                                            <div class="d-flex align-items-center">
                                                <label class="mr-3 mb-0">الحالة: </label>
                                                <select class="form-control selectpicker bordered"
                                                        id="kt_datatable_search_status">
                                                    <option value="">الكل</option>
                                                    <option value="active">منشور</option>
                                                    <option value="draft">معطل</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        "use strict";
        var KTDatatableRemoteAjaxDemo = function () {
            var demo = function () {
                var datatable = $('#kt_datatable').KTDatatable({
                    data: {
                        saveState: false,
                        type: 'remote',
                        source: {
                            read: {
                                'method': 'GET',
                                url: '{{ route('admin.recruitments.index_applications',$id) }}',
                                params: {
                                    datatable: 1
                                },
                                map: function (raw) {
                                    var dataSet = raw;
                                    if (typeof raw.data !== 'undefined') {
                                        dataSet = raw.data;
                                    }
                                    return dataSet;
                                },
                            },
                        },
                        pageSize: 20,
                        serverPaging: true,
                        serverFiltering: true,
                        serverSorting: true,
                    },
                    layout: {
                        scroll: false,
                        footer: false,
                    },
                    translate: DatatableTranslation,
                    sortable: true,
                    pagination: true,
                    search: {
                        input: $('#kt_datatable_search_query'),
                    },
                    columns: [
                        {
                            field: 'sort',
                            title: ' الاسم كامل',
                            width: 270,
                            template: function (r) {
                                return '<span class="svg-icon svg-icon-primary svg-icon-2x handler">\
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">\
                                  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">\
                                  <rect x="0" y="0" width="24" height="24"></rect>\
                                  <circle fill="#000000" cx="12" cy="5" r="2"></circle>\
                                  <circle fill="#000000" cx="12" cy="12" r="2"></circle>\
                                  <circle fill="#000000" cx="12" cy="19" r="2"></circle>\
                                  </g>\
                                </svg>\
                            </span><span>' + str_limit(r.full_name, 35) + '</span><input type="hidden" name="sort[' + r.id + ']" value="' + r.sort + '" class="sort">';
                            }
                        },

                        {
                            field: 'nationality',
                            title: ' الجنسية ',
                            width: 150,
                            template: function (r) {
                                return r.nationality;
                            },
                        },
                        {
                            field: 'qualification',
                            title: ' المؤهل العلمي ',
                            width: 150,
                            template: function (r) {
                                return r.qualification;
                            },
                        },

                        {
                            field: 'seen',
                            title: 'عدد القراءات',
                            width: 120
                        },
                        {
                            field: 'created_at',
                            title: 'تاريخ الاضافة',
                            textAlign: 'center',
                            template: function (r) {
                                return `<span data-toggle="tooltip" data-theme="dark" title="` + moment(r.created_at).format('LLLL') + `">` + moment(r.created_at).fromNow(true) + `</span>`;
                            }
                        },
                        {
                            field: 'cv_file',
                            title: ' السيرة الذاتية ',
                            sortable: false,
                            template: function (r) {
                                    return `<a href="${r.cv_file}" download >CV </a>`;
                            }
                        }
                        ],
                });
                $("#kt_datatable").on("datatable-on-layout-updated", function () {
                    init_sortable();
                })
                $('#kt_datatable_search_status').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'status');
                });

                $('#kt_datatable_search_parent').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'parent_id');
                });
                $('#kt_datatable_search_status, #kt_datatable_search_category, #kt_datatable_search_parent').selectpicker();
            };
            var init_sortable = function () {
                var $this = $(this), $sort = [];
                $(".datatable-table .datatable-body .datatable-row input.sort").each(function (index, element) {
                    $sort[index] = $(element).val();
                });
                $(".datatable-table .datatable-body").sortable({
                    connectWith: ".handler",
                    items: ".datatable-row",
                    opacity: 0.8,
                    handle: '.handler',
                    coneHelperSize: true,
                    helper: "clone",
                    tolerance: "pointer",
                    forcePlaceholderSize: !0,
                    revert: 250,
                    update: function (event, ui) {
                        $.each($sort, function (index, sort) {
                            $('input.sort:eq(' + index + ')').val(sort);
                        });
                        KTApp.block('body');
                        $.ajax({
                            type: "POST",
                            url: '{{ route('admin.sort','page') }}',
                            data: $('table :input.sort').serialize() + '&_token=' + CSRF_TOKEN,
                            success: function ($response) {
                            },
                            complete: function () {
                                KTApp.unblock('body');
                            },
                            error: function () {
                                KTApp.unblock('body');
                            },
                            dataType: 'JSON'
                        });
                    }
                });
            }
            return {
                init: function () {
                    demo();
                    init_sortable();
                },
            };
        }();
        jQuery(document).ready(function () {
            KTDatatableRemoteAjaxDemo.init();
        });
    </script>
@endpush
