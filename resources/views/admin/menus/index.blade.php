@extends('admin.layout.app')
@section('menu_item_active','menus')
@section('title','القوائم')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.menus.index') }}" class="text-muted">القوائم</a>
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
                            <h3 class="card-label">القوائم
                                <span class="d-block text-muted pt-2 font-size-sm">جدول القوائم</span></h3>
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
                                                <label class="mr-3 mb-0 d-none d-md-block">الحالة: </label>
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
                                url: '{{ route('admin.menus.index') }}',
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
                            field: 'title',
                            title: 'العنوان',
                            width: 270,
                            autoHide: false,
                        },
                        {
                            field: 'links_count',
                            title: 'عدد الروابط',
                            textAlign: 'center',
                        },
                        {
                            field: 'status',
                            title: 'الحالة',
                            sortable: false,
                            template: function (r) {
                                if (r.status == 0) {
                                    return `<a href="javascript:;" data-status="0" data-url="{{ route('admin.menus.index') }}/` + r.id + `/status" class="label label-lg label-light-warning label-inline toggle-status">معطل</a>`;
                                }
                                return `<a href="javascript:;" data-status="1" data-url="{{ route('admin.menus.index') }}/` + r.id + `/status" class="label label-lg label-light-success label-inline toggle-status">فعال</a>`;
                            }
                        }, {
                            field: 'Actions',
                            title: 'إجراءات',
                            sortable: false,
                            width: 125,
                            overflow: 'visible',

                            template: function (r) {
                                return '\
                        <a href="{{ route('admin.menus.index') }}/' + r.id + '/edit' + '" class="btn btn-sm btn-clean btn-icon" title="تعديل">\
                            <span class="svg-icon svg-icon-md">\
                                                                \<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path><path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="#000000"></path></g></svg>\
                            </span>\
                        </a>\
                    ';
                            },
                        }],
                });
                $("#kt_datatable").on("datatable-on-layout-updated", function () {
                })
                $('#kt_datatable_search_status').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'status');
                });
                $('#kt_datatable_search_category').on('change', function () {
                    datatable.search($(this).val().toLowerCase(), 'category_id');
                });
                $('#kt_datatable_search_status, #kt_datatable_search_category').selectpicker();
            };
            return {
                init: function () {
                    demo();
                },
            };
        }();
        jQuery(document).ready(function () {
            KTDatatableRemoteAjaxDemo.init();
            $(document).on('change', '.article-status-check', function () {
                if ($(this).is(':checked')) {
                    $(this).closest('tr').removeClass('disabled');
                } else {
                    $(this).closest('tr').addClass('disabled');
                }
            });
        });
    </script>
@endpush
