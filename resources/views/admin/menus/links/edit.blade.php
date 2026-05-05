<form action="{{ route('admin.links.update',$link) }}" class="ajax needs-validation"
      data-after-submit="after_update_link" novalidate data-notify="true">
    @method('PUT')
    @csrf
    <div class="offcanvas-wrapper mb-5 scroll-pull">
        <div class="form-group">
            <label>العنوان (عربي)</label>
            <input type="text" class="form-control" placeholder=""
                   name="ar_title" required value="{{ $link->ar_title }}">
        </div>
        <div class="form-group">
            <label>العنوان (english)</label>
            <input type="text" class="form-control" placeholder=""
                   name="en_title" required value="{{ $link->en_title }}">
        </div>
        <div class="form-group">
            <label>الرابط</label>
            <input type="url" class="form-control" placeholder=""
                   name="link" required value="{{ $link->link }}">
        </div>
        <div class="form-group">
            <label>الأيقونة (svg)</label>
            <textarea name="icon" id="" cols="30" rows="3"
                      class="form-control">{!! $link->icon !!}</textarea>
        </div>
        <div class="form-group row">
            <label class="col-3 col-form-label">فعال</label>
            <div class="col-3">
															<span class="switch switch-sm switch-icon">
																<label>
                                  <input type="hidden" name="status" value="0">
																	<input type="checkbox"
                                                                           @if($link->status) checked="checked" @endif
                                                                           name="status" value="1">
																	<span></span>
																</label>
															</span>
            </div>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary la-pull-left ml-2">حفظ</button>
            <a href="javascript:$('#editLinkModal').modal('hide')" type="button"
               class="btn btn-secondary la-pull-left">اغلاق</a>
        </div>
    </div>
</form>
