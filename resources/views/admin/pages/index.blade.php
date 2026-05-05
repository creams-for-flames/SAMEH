@extends('admin.layout.app')
@section('menu_item_active','pages')
@section('title','الصفحات')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.pages.index') }}" class="text-muted">الصفحات</a>
        </li>
        <li class="breadcrumb-item">
            عرض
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
                            <h3 class="card-label">الصفحات
                                <span class="d-block text-muted pt-2 font-size-sm">جدول الصفحات</span></h3>
                        </div>
                        <div class="card-toolbar">
                            <a href="{{ route('admin.pages.create') }}"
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
                                                <label class="mr-3 mb-0">التصنيف: </label>
                                                <select class="form-control kt-select2"
                                                        id="kt_datatable_search_category" name="category_id">
                                                    <option value="0">الكل</option>
                                                    @foreach(\App\Models\Category::where('type','page')->sorted()->get() as $r)
                                                        <option value="{{ $r->id }}">{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 my-2 my-md-0">
                                            <div class="d-flex align-items-center">
                                                <label class="mr-3 mb-0">تتبع ل: </label>
                                                <select class="form-control kt-select2"
                                                        id="kt_datatable_search_parent" name="parent_id">
                                                    <option value="0">الكل</option>
                                                    @foreach(\App\Models\Page::root()->sorted()->get() as $r)
                                                        <option value="{{ $r->id }}">{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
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
                                url: '{{ route('admin.pages.index') }}',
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
                            title: 'عنوان الصفحة',
                            width: 270,
                            autoHide: false,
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
                            </span><span>' + str_limit(r.ar_title, 35) + '</span><input type="hidden" name="sort[' + r.id + ']" value="' + r.sort + '" class="sort">';
                            }
                        },
                        {
                            field: 'category_id',
                            title: 'التصنيف',
                            width: 150,
                            template: function (r) {
                                    if (r.category !== null) {
                                    return r.category.ar_title;
                                }
                                return '';
                            },
                        },
                        {
                            field: 'parent_id',
                            title: 'تتبع ل',
                            width: 150,
                            template: function (r) {
                                if (r.parent !== null) {
                                    return r.parent.ar_title;
                                }
                                return '';
                            },
                        },
                        {
                            field: 'views',
                            title: 'عدد القراءات',
                            width: 120
                        },
                        // {
                        //     field: 'created_at',
                        //     title: 'تاريخ الاضافة',
                        //     textAlign: 'center',
                        //     template: function (r) {
                        //         return `<span data-toggle="tooltip" data-theme="dark" title="` + moment(r.created_at).format('LLLL') + `">` + moment(r.created_at).fromNow(true) + `</span>`;
                        //     }
                        // },
                        {
                            field: 'status',
                            title: 'الحالة',
                            sortable: false,
                            template: function (r) {
                                if (r.status == 0) {
                                    return `<a href="javascript:;" data-status="0" data-url="{{ route('admin.pages.index') }}/` + r.id + `/status" class="label label-lg label-light-warning label-inline toggle-status">معطل</a>`;
                                }
                                return `<a href="javascript:;" data-status="1" data-url="{{ route('admin.pages.index') }}/` + r.id + `/status" class="label label-lg label-light-success label-inline toggle-status">فعال</a>`;
                            }
                        }, {
                            field: 'Actions',
                            title: 'إجراءات',
                            sortable: false,
                            width: 125,
                            overflow: 'visible',
                            template: function (r) {
                                return '\
                        <a href="{{ route('admin.pages.index') }}/' + r.id + '/edit' + '" class="btn btn-sm btn-clean btn-icon" title="تعديل">\
                            <span class="svg-icon svg-icon-md">\
                                                            \<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path><path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="#000000"></path></g></svg>\
                            </span>\
                        </a>\
                        <a href="javascript:;" data-url="{{ route('admin.pages.index') }}/' + r.id + '' + '"  class="btn btn-sm btn-clean btn-icon delete" title="حذف">\
                            <span class="svg-icon svg-icon-md">\
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">\
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">\
                                        <rect x="0" y="0" width="24" height="24"/>\
                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>\
                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>\
                                    </g>\
                                </svg>\
                            </span>\
                        </a>\
                        <a href="' + r.route + '" target="_blank" class="btn btn-sm btn-clean btn-icon " title="معاينة">\
                            <span class="svg-icon svg-icon-md">\
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">\
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">\
                                    <rect x="0" y="0" width="24" height="24"></rect>\
                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>\
                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"></path>\
                                    </g>\
                                    </svg>\
                            </span>\
                        </a>\
                    ';
                            },
                        }],
                });
                $("#kt_datatable").on("datatable-on-layout-updated", function () {
                    init_sortable();
                })
                $('#kt_datatable_search_status').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'status');
                });
                $('#kt_datatable_search_category').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'category_id');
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
