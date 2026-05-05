@extends('admin.layout.app')
@section('content')
  <div class="m-grid__item m-grid__item--fluid m-wrapper">
    <div class="m-subheader ">
      <div class="d-flex align-items-center">
        <div class="mr-auto">
          <h3 class="m-subheader__title m-subheader__title--separator">مجموعات الصلاحيات</h3>
          <ul class="m-subheader__breadcrumbs m-nav m-nav--inline">
            <li class="m-nav__item m-nav__item--home">
              <a href="{{ route('admin.dashboard') }}" class="m-nav__link m-nav__link--icon">
                <i class="m-nav__link-icon la la-home"></i>
              </a>
            </li>
            <li class="m-nav__separator">-</li>
            <li class="m-nav__item">
              <a href="{{ route('admin.roles.index') }}" class="m-nav__link">
                <span class="m-nav__link-text">مجموعات الصلاحيات</span>
              </a>
            </li>
            <li class="m-nav__separator">-</li>
            <li class="m-nav__item">
              <a class="m-nav__link">
                <span class="m-nav__link-text">تعديل</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="m-content">
      <form action="{{ route('admin.roles.update',$role) }}" method="post" class="m-form m-form--state validate">
        @method('PUT')
        {{ csrf_field() }}
        <div class="row">
          <div class="col-lg-12">
            <div class="m-portlet m-portlet--head-sm m-portlet--responsive-mobile" id="main_portlet">
              <div class="m-portlet__head">
                <div class="m-portlet__head-wrapper">
                  <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                      <h3 class="m-portlet__head-text">
                        تعديل مجموعة
                      </h3>
                    </div>
                  </div>
                  <div class="m-portlet__head-tools">
                    @if(url()->previous()!=url()->current())
                      <a href="{{ url()->previous() }}"
                         class="btn m-btn--square m-btn--sm m-btn m-btn--icon m-btn--wide btn-secondary m--margin-right-10">
                                        <span>
                                            <i class="la la-arrow-right"></i>
                                            <span>رجوع</span>
                                        </span>
                      </a>
                    @endif
                    <button type="submit" name="status" value="save_redirect"
                            class="btn m-btn--square m-btn--sm m-btn m-btn--icon m-btn--wide btn-info m--margin-right-10">
                                        <span>
                                            <i class="la la-mail-forward"></i>
                                            <span>حفظ وعودة للأرشيف</span>
                                        </span>
                    </button>
                    <button type="submit" name="status" value="save"
                            class="btn m-btn--square m-btn--sm m-btn m-btn--icon m-btn--wide btn-success">
                                        <span>
                                            <i class="la la-check"></i>
                                            <span>حفظ</span>
                                        </span>
                    </button>
                  </div>
                </div>
              </div>
              <div class="m-portlet__body">
                <div class="form-group">
                  <label class="col-form-label">العنوان</label>
                  <input type="text" class="form-control m-input--square" name="name"
                         value="{{ $role->name }}" data-rule-required="true">
                </div>
                <div class="m-form m-form--label-align-right m-form--state-">
                  <div class="table-responsive m-badge-bordered--primary ">
                    <table class="table table-striped table-hover border">
                      <thead>
                      <tr>
                        <th class="text-left">
                          <label class="m-checkbox m-checkbox--state-success">
                            <input id="checkAll" type="checkbox"> التطبيقات
                            <span></span>
                          </label>
                        </th>
                        <th class="text-center">عرض</th>
                        <th class="text-center">اضافة</th>
                        <th class="text-center">تعديل</th>
                        <th class="text-center">حذف</th>
                        <th class="text-center">تفعيل/تعطيل</th>
                        <th class="text-center">ترتيب</th>
                        <th class="text-center">تفاصيل</th>
                        <th class="text-center">سلة المهملات</th>
                      </tr>
                      </thead>
                      <tbody>
                      @foreach($routes as $k=>$app)
                        @if(is_array($app))
                          <tr>
                            <td class="text-left">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       class="app" {{ array_get($role_routes_array,"admin.$k") ? 'checked':'' }}> {{ trans('app.tables.'.$k) }}
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.index" {{ in_array("admin.{$k}.index",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.create" {{ in_array("admin.{$k}.create",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.edit" {{ in_array("admin.{$k}.edit",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.destroy" {{ in_array("admin.{$k}.destroy",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.status" {{ in_array("admin.{$k}.status",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.sort" {{ in_array("admin.{$k}.sort",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.show" {{ in_array("admin.{$k}.show",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                            <td class="text-center">
                              <label class="m-checkbox m-checkbox--state-success">
                                <input type="checkbox"
                                       name="routes[]"
                                       value="admin.{{ $k }}.trash" {{ in_array("admin.{$k}.trash",$role_routes)?'checked':'' }}>
                                <span></span>
                              </label>
                            </td>
                          </tr>
                        @else
                          <input type="hidden" name="routes[]" value="{{ $app }}">
                        @endif
                      @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="m-portlet m-portlet--mobile">
              <div class="m-portlet__body">
                <div class="row">
                  <div class="col">
                    <label class="m-checkbox m-checkbox--state-success" style="margin-right: 9px;">
                      <input id="categories" type="checkbox">التصنيفات
                      <span></span>
                    </label>
{{--                    <label class="m-checkbox m-checkbox--state-success pull-left"--}}
{{--                           style="padding-left:30px;padding-right:0;margin-left:11px;">--}}
{{--                      <input id="need_review" type="checkbox">يحتاج الى مراجعة--}}
{{--                      <span style="right: auto;left: 0;"></span>--}}
{{--                    </label>--}}
                    <div class="m-scrollable" data-scrollable="true" style="height: 400px">
                      <div class="table-responsive m-badge-bordered--primary ">
                        <table class="table table-striped table-hover border">
                          <tbody>
                          @foreach(\App\Category::all() as $r)
                            <tr>
                              <td class="text-left">
                                <label class="m-checkbox m-checkbox--state-success">
                                  <input type="checkbox" class="category" value="1"
                                         name="categories[{{ $r->id }}]" {{ $role_categories->get($r->id)?'checked':'' }}> {{ $r->title }}
                                  <span></span>
                                </label>
                              </td>
{{--                              <td class="text-right">--}}
{{--                                <label class="m-checkbox m-checkbox--state-success"--}}
{{--                                       style="position:static;overflow: hidden;">--}}
{{--                                  <input type="checkbox" class="need_review" value="1"--}}
{{--                                         name="categories[{{ $r->id }}][need_review]" {{ @$role_categories->get($r->id)->pivot->need_review ? 'checked':'' }}>--}}
{{--                                  <span style="position:relative;display: block;top: 0;"></span>--}}
{{--                                </label>--}}
{{--                              </td>--}}
                            </tr>
                          @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <label class="m-checkbox m-checkbox--state-success" style="margin-right: 9px;">
                      <input id="other_permissions" type="checkbox">صلاحيات اخرى
                      <span></span>
                    </label>
                    <div class="m-scrollable" data-scrollable="true" style="height: 400px">
                      <div class="table-responsive m-badge-bordered--primary ">
                        <table class="table table-striped table-hover border">
                          <tbody>
                          @foreach($routes as $k=>$app)
                            @if(is_array($app))
                              @foreach($app as $r)
                                @if(!in_array($r,["admin.{$k}.index","admin.{$k}.create","admin.{$k}.store","admin.{$k}.edit","admin.{$k}.update","admin.{$k}.destroy","admin.{$k}.trash","admin.{$k}.status","admin.{$k}.show"]))
                                  <tr>
                                    <td class="text-left">
                                      <label class="m-checkbox m-checkbox--state-success">
                                        <input type="checkbox" class="other_permissions"
                                               name="routes[]"
                                               {{ in_array($r,$role_routes)?'checked':'' }}
                                               value="{{ $r }}"> {{ trans("app.other_routes.{$r}") }}
                                        <span></span>
                                      </label>
                                    </td>
                                  </tr>
                                @endif
                              @endforeach
                            @endif
                          @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
@section('bottom')
  <script type="text/javascript">
    $(document).on('change', '#checkAll', function (event) {
      var $checked = $(this).prop('checked');
      $('input.app').prop('checked', $checked);
      $('input.app').trigger('change')
    });
    $(document).on('change', '.app', function (event) {
      var $checked = $(this).prop('checked');
      $(this).closest('tr').find('input[type="checkbox"]').prop('checked', $checked)
    });
    $(document).on('change', '#categories', function (event) {
      var $checked = $(this).prop('checked');
      $('input.category').prop('checked', $checked);
      $('input.category').trigger('change')
    });
    $(document).on('change', '#need_review', function (event) {
      var $checked = $(this).prop('checked');
      $('input.need_review').prop('checked', $checked);
      $('input.need_review').trigger('change')
    });
  </script>
@endsection
