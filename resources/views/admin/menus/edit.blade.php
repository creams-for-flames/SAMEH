@extends('admin.layout.app')
@section('menu_item_active','menus')
@section('title','القوائم')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.menus.index') }}" class="text-muted">القوائم</a>
        </li>
        <li class="breadcrumb-item">
            {{ $menu->title }}
        </li>
    </ul>
@endsection
@push('head')
    <style>
        .dd-dragel{
            display: none !important;
        }
        .dd-item, .dd-empty, .dd-placeholder{
            display: block;
            position: relative;
            margin: 0;
            padding: 0;
            min-height: 20px;
            font-size: 13px;
            line-height: 20px;
        }
        .dd-list{
            display: block;
            position: relative;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .dd-item, .dd-empty, .dd-placeholder{
            display: block;
            position: relative;
            margin: 0;
            padding: 0;
            min-height: 20px;
            font-size: 13px;
            line-height: 20px;
        }
        .dd-list .label-info, #menu.dd .label-info{
            font-size: 18px;
            padding: 9px 14px 10px;
            margin: 1px 0 0 1px;
            color: #333;
            background-color: transparent;
        }
        .dd-list .dd-handle, #menu.dd .dd-handle{
            display: block;
            margin: 5px 0;
            color: #333;
            padding: 9px 14px;
            text-decoration: none;
            border: 1px solid #e7eaec;
            background: #f9f9f9;
            -webkit-border-radius: 3px;
            border-radius: 3px;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
        }
        .dd-item[data-status="0"] *:not(button){
            color: #b5b3b3 !important;
        }
    </style>
@endpush
@section('content')
    <div class="d-flex flex-column-fluid">
        <div class="container">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">{{ $menu->title }}</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('admin.links.create',$menu) }}"
                           class="btn btn-primary font-weight-bolder create">
                            أضف رابط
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
											</span>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {!! $tree !!}
                    <input type="hidden" id="menu-output" name="menu">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="createLinkModal" tabindex="-1"
         role="dialog" aria-labelledby="createLinkModal"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createLinkModalLabel">رابط جديد</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editLink" tabindex="-1"
         role="dialog" aria-labelledby="editLink"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLinkLabel">تعديل تصنيف</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">{content}</div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="{{ asset('metronic7/plugins/custom/nestable/jquery.nestable-rtl.css') }}">
    <script src="{{ asset('metronic7/plugins/custom/nestable/jquery.nestable-rtl.js') }}"
            type="text/javascript"></script>
    <script>
        const $menu = $('#menu');
        function updateOutput() {
            if (window.JSON) {
                $('#menu-output').val();
                $.ajax({
                    type: "PUT",
                    url: '{{ route('admin.menus.update',$menu) }}',
                    data: {_token: CSRF_TOKEN, menu: window.JSON.stringify($menu.nestable('serialize'))},
                    success: function ($response) {
                        notify('success', 'تم الحفظ')
                    },
                    complete: function (XHR) {
                        KTApp.unblock("body")
                    },
                    error: function ($response) {
                        KTApp.unblock("body")
                    },
                    dataType: 'JSON'
                });
            } else {
                notify('error', 'JSON browser support required for this app.');
            }
        }
        $menu.nestable({
            maxDepth: 2,
            group: 1,
            collapseBtnHTML: '',
            expandBtnHTML: ''
        }).on('change', updateOutput);
    </script>
    <script>
        function after_add_link($form, $response) {
            $('#' + $form.closest('.modal').attr('id')).modal('hide');

            notify('success', $response.msg);
            var menu = $menu
            list = menu.find('> ol.dd-list');
            if (list.length < 1) {
                list = menu.html('<ol class="dd-list"></ol>');
            }
            var data = $response.data;
            var newElement = `
            <li class="dd-item item" data-id="` + data.id + `" data-status="` + data.status + `" >
                        <span class="float-right pt-1">
                         <a href="` + '{{ route('admin.links.edit', 0) }}'.replace(0, data.id) + `" class="btn btn-sm btn-clean btn-icon edit" title="تعديل">
                         <span class="svg-icon svg-icon-md"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path><path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="#000000"></path></g></svg>
                         </span>
                         </a>
                         <a href="javascript:;" data-url="` + '{{route('admin.links.destroy', 0)}}'.replace(0, data.id) + `" class="btn btn-sm btn-clean btn-icon delete" title="حذف">
                         <span class="svg-icon svg-icon-md">
                         <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <rect x="0" y="0" width="24" height="24"></rect>
                         <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>
                         <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>
                         </g> </svg> </span> </a> <a href="` + data.link + `" target="_blank" class="btn btn-sm btn-clean btn-icon " title="معاينة">
                         <span class="svg-icon svg-icon-md">
                         <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <rect x="0" y="0" width="24" height="24"></rect>
                         <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                         <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"></path>
                         </g></svg></span></a></span>
                         <div class="dd-handle"><span class="">` + data.ar_title + `</span></div></li>`;
            list.append(newElement);
            $menu.nestable({maxDepth: 2});
            $form.trigger("reset");
        }

        function after_update_link($form, $response) {
            $('#' + $form.closest('.modal').attr('id')).modal('hide');

            notify('success', $response.msg);
            var data = $response.data;
            $('.dd-item.item[data-id="' + data.id + '"] .dd-handle > span').text(data.ar_title);

            $form.trigger("reset");
        }

        $(document).on('click', '.create', function (e) {
            e.preventDefault();
            var $this = $(this);
            KTApp.blockPage();
            $.get($this.attr('href'), function (data) {
                $('#createLinkModal .modal-body').html(data)
                KTApp.unblockPage();
                $('#createLinkModal').modal('show');
            });
        });
        $(document).on('click', '.edit', function (e) {
            e.preventDefault();
            var $this = $(this);
            KTApp.blockPage();
            $.get($this.attr('href'), function (data) {
                $('#editLink .modal-body').html(data)
                KTApp.unblockPage();
                $('#editLink').modal('show');
            });
        });
        $(document).on('click', '.delete', function (e) {
            e.preventDefault();
            var $this = $(this);
            Swal.fire({
                title: "هل أنت متأكد؟",
                text: "لا تستطيع استرجاع العناصر المحذوفة!",
                showCancelButton: true,
                cancelButtonText: 'إلغاء',
                confirmButtonText: "نعم!",
                customClass: {
                    confirmButton: "btn btn-danger",
                    cancelButton: "btn btn-default"
                }
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "DELETE",
                        url: $this.attr('data-url'),
                        data: {
                            _token: CSRF_TOKEN
                        },
                        success: function ($response) {
                            $this.closest('.item').remove();
                        },
                        complete: function (XHR) {
                        },
                        error: function ($response) {
                        },
                        dataType: 'JSON'
                    });
                }
            });
        });
    </script>
@endpush
